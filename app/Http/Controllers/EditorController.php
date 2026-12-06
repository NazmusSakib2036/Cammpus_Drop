<?php

namespace App\Http\Controllers;

use App\Models\Customization;
use App\Models\Design;
use App\Models\Product;
use App\Models\ProductMaterial;
use App\Models\Setting;
use App\Services\AiPrintFileGenerator;
use App\Services\ColorConverter;
use App\Services\TemplateCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EditorController extends Controller
{
    /**
     * Display the 2D Fabric.js Design Editor.
     */
    public function index(Request $request)
    {
        $products = Product::where('is_active', true)
            ->where('is_customizable', true)
            ->with(['variants', 'materials'])
            ->get();

        // Build reliable map from garmentType ('jersey', 'tshirt', 'hoodie', 'bag', 'cap') -> real DB Product
        $productByType = [];
        foreach ($products as $prod) {
            $slug = strtolower($prod->slug ?? '');
            $type = match ($prod->default_model_type) {
                'tote' => 'bag',
                'jersey', 'tshirt', 'hoodie', 'cap' => $prod->default_model_type,
                default => str_contains($slug, 'jersey') ? 'jersey'
                    : (str_contains($slug, 'tote') || str_contains($slug, 'bag') ? 'bag'
                    : (str_contains($slug, 'hoodie') ? 'hoodie'
                    : (str_contains($slug, 'snapback') || str_contains($slug, 'cap') ? 'cap' : 'tshirt'))),
            };
            // Prefer products that have materials attached (avoid non-merch test entries)
            if (!isset($productByType[$type]) || $prod->materials->count() > $productByType[$type]->materials->count()) {
                $productByType[$type] = $prod;
            }
        }
        $productIdMap = collect($productByType)->map(fn ($p) => $p->id)->all();

        // Optional preloaded template from Home / Gallery / Themes
        $preloadedTemplate = TemplateCatalog::find($request->query('template'));

        // Optional preloaded customization by id, load, or customization
        $customization = null;
        $loadParam = $request->query('customization_id', $request->query('load', $request->query('customization')));
        if (!empty($loadParam)) {
            $customization = Customization::with('product')->find($loadParam);
        }

        if ($customization && $customization->product) {
            $selectedProduct = $customization->product;
            $selectedProductId = $selectedProduct->id;
        } elseif ($preloadedTemplate && isset($productByType[$preloadedTemplate['product_type']])) {
            $selectedProduct = $productByType[$preloadedTemplate['product_type']];
            $selectedProductId = $selectedProduct->id;
        } else {
            $selectedProductId = $request->query('product_id', $products->first()?->id);
            $selectedProduct = Product::with(['variants', 'materials'])->find($selectedProductId) ?? $products->first();
        }

        // Optional preloaded design from catalog
        $preloadedDesign = null;
        if ($request->filled('design_id')) {
            $preloadedDesign = Design::find($request->design_id);
        }

        // Optional preloaded artwork from AI Studio
        $importedArtwork = $request->query('imported_artwork');
        $importedTitle = $request->query('imported_title', $preloadedTemplate['name'] ?? 'My Custom Campus Merch');

        // Fetch user's saved designs for quick modal/drawer switching inside the canvas editor
        $userSavedDesigns = collect();
        if (Auth::check()) {
            $userSavedDesigns = Customization::where('user_id', Auth::id())
                ->with('product')
                ->latest()
                ->take(30)
                ->get();
        }

        $formattedSavedDesigns = $userSavedDesigns->map(function ($d) {
            return [
                'id' => $d->id,
                'title' => $d->title,
                'is_2d' => $d->is2D(),
                'product_id' => $d->product_id,
                'product_name' => $d->product?->name ?? 'Custom Garment',
                'preview_front_url' => $d->preview_front_url ?? ($d->product?->featured_image_url ?? $d->product?->featured_image),
                'edit_url' => $d->getEditUrl(),
                'created_at' => $d->created_at->diffForHumans(),
                'config' => $d->config_json,
            ];
        })->values()->all();

        $allMaterials = ProductMaterial::with('product')->get();
        $settings = Setting::all()->pluck('value', 'key');
        $templateCatalog = TemplateCatalog::all();
        $gradientPresets = TemplateCatalog::gradientPresets();

        return view('editor.index', compact(
            'products',
            'selectedProduct',
            'customization',
            'userSavedDesigns',
            'formattedSavedDesigns',
            'preloadedDesign',
            'preloadedTemplate',
            'templateCatalog',
            'gradientPresets',
            'productIdMap',
            'importedArtwork',
            'importedTitle',
            'allMaterials',
            'settings'
        ));
    }

    /**
     * Persist 2D Design configuration in MySQL.
     */
    public function save(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please sign in to save your design.',
                'redirect' => route('login'),
            ], 401);
        }

        foreach (['front_canvas', 'back_canvas', 'left_sleeve_canvas', 'right_sleeve_canvas'] as $canvasKey) {
            if (is_string($request->input($canvasKey))) {
                $decoded = json_decode($request->input($canvasKey), true);
                if (is_array($decoded)) {
                    $request->merge([$canvasKey => $decoded]);
                }
            }
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'customization_id' => 'nullable|exists:customizations,id',
            'title' => 'required|string|max:255',
            'product_color' => 'required|string|max:20',
            'garment_size' => 'required|string|max:10',
            'current_view' => 'required|string|in:front,back,left_sleeve,right_sleeve',
            'front_canvas' => 'required|array',
            'back_canvas' => 'nullable|array',
            'left_sleeve_canvas' => 'nullable|array',
            'right_sleeve_canvas' => 'nullable|array',
            'preview_front' => 'nullable|string',
            'preview_back' => 'nullable|string',
            'preview_left_sleeve' => 'nullable|string',
            'preview_right_sleeve' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $configPayload = [
                'editor_type' => '2d',
                'garment_type' => $request->input('garment_type'),
                'product_color' => $validated['product_color'],
                'cmyk_primary' => ColorConverter::formatCmyk($validated['product_color']),
                'color_mode' => $request->input('color_mode', 'solid'),
                'product_color_secondary' => $request->input('product_color_secondary', '#1E3A8A'),
                'cmyk_secondary' => ColorConverter::formatCmyk($request->input('product_color_secondary', '#1E3A8A')),
                'gradient_angle' => $request->input('gradient_angle', 'vertical'),
                'garment_size' => $validated['garment_size'],
                'current_view' => $validated['current_view'],
                'fabric_id' => $request->input('fabric_id'),
                'fabric_name' => $request->input('fabric_name'),
                'jersey_pattern' => $request->input('jersey_pattern', 'solid'),
                'jersey_accent_color' => $request->input('jersey_accent_color', '#06B6D4'),
                'collar_style' => $request->input('collar_style', 'vneck'),
                'collar_color' => $request->input('collar_color', '#0B132B'),
                'cuff_color' => $request->input('cuff_color', $request->input('jersey_accent_color', '#06B6D4')),
                'sleeve_stripe' => $request->boolean('sleeve_stripe', true),
                'sleeve_text' => $request->input('sleeve_text', ''),
                'template_id' => $request->input('template_id'),
                'front_canvas' => $validated['front_canvas'],
                'back_canvas' => $validated['back_canvas'] ?? [],
                'left_sleeve_canvas' => $validated['left_sleeve_canvas'] ?? [],
                'right_sleeve_canvas' => $validated['right_sleeve_canvas'] ?? [],
            ];

            $previewFront = $this->storeBase64Image($validated['preview_front'] ?? null, 'front');
            $previewBack = $this->storeBase64Image($validated['preview_back'] ?? null, 'back');
            $previewLeftSleeve = $this->storeBase64Image($validated['preview_left_sleeve'] ?? null, 'lsleeve');
            $previewRightSleeve = $this->storeBase64Image($validated['preview_right_sleeve'] ?? null, 'rsleeve');
            if ($previewLeftSleeve) $configPayload['preview_left_sleeve'] = $previewLeftSleeve;
            if ($previewRightSleeve) $configPayload['preview_right_sleeve'] = $previewRightSleeve;

            $configPayload['ai_print_file'] = AiPrintFileGenerator::saveAiFileForSpec([
                'title' => $validated['title'],
                'garment_type' => $configPayload['garment_type'] ?: 'jersey',
                'garment_size' => $validated['garment_size'],
                'fabric_name' => $configPayload['fabric_name'] ?: 'Pro Performance Fabric',
                'color_mode' => $configPayload['color_mode'],
                'product_color' => $configPayload['product_color'],
                'product_color_secondary' => $configPayload['product_color_secondary'],
                'gradient_angle' => $configPayload['gradient_angle'],
                'jersey_pattern' => $configPayload['jersey_pattern'],
                'jersey_accent_color' => $configPayload['jersey_accent_color'],
                'collar_style' => $configPayload['collar_style'],
                'collar_color' => $configPayload['collar_color'],
                'cuff_color' => $configPayload['cuff_color'],
                'sleeve_stripe' => $configPayload['sleeve_stripe'],
                'sleeve_text' => $configPayload['sleeve_text'],
                'front_canvas' => $configPayload['front_canvas'],
                'back_canvas' => $configPayload['back_canvas'],
                'left_sleeve_canvas' => $configPayload['left_sleeve_canvas'],
                'right_sleeve_canvas' => $configPayload['right_sleeve_canvas'],
                'preview_front' => $previewFront,
                'preview_back' => $previewBack,
                'preview_left_sleeve' => $previewLeftSleeve,
                'preview_right_sleeve' => $previewRightSleeve,
            ], 'studio');

            $saveAsNew = $request->boolean('save_as_new', false);

            if (!empty($validated['customization_id']) && !$saveAsNew) {
                $customization = Customization::where('id', $validated['customization_id'])
                    ->where('user_id', Auth::id())
                    ->firstOrFail();

                $customization->update([
                    'product_id' => $validated['product_id'],
                    'title' => $validated['title'],
                    'config_json' => $configPayload,
                    'preview_front' => $previewFront ?? $customization->preview_front,
                    'preview_back' => $previewBack ?? $customization->preview_back,
                ]);
            } else {
                $customization = Customization::create([
                    'user_id' => Auth::id(),
                    'product_id' => $validated['product_id'],
                    'title' => $validated['title'],
                    'config_json' => $configPayload,
                    'preview_front' => $previewFront,
                    'preview_back' => $previewBack,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'customization_id' => $customization->id,
                'title' => $customization->title,
                'product_id' => $customization->product_id,
                'product_name' => $customization->product?->name ?? 'Custom Merch',
                'preview_front_url' => $customization->preview_front_url,
                'edit_url' => route('editor.index', ['customization_id' => $customization->id]),
                'message' => 'Design saved successfully to your cloud studio! Reopen anytime from Saved Designs.',
                'redirect' => route('editor.index', ['customization_id' => $customization->id]),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to save design: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get user saved designs for the in-editor drawer/modal.
     */
    public function myDesigns()
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'designs' => []], 401);
        }

        $designs = Customization::where('user_id', Auth::id())
            ->with('product')
            ->latest()
            ->take(40)
            ->get()
            ->map(function ($cust) {
                return [
                    'id' => $cust->id,
                    'title' => $cust->title,
                    'is_2d' => $cust->is2D(),
                    'product_id' => $cust->product_id,
                    'product_name' => $cust->product?->name ?? 'Custom Garment',
                    'preview_front_url' => $cust->preview_front_url ?? ($cust->product?->featured_image_url ?? $cust->product?->featured_image),
                    'edit_url' => $cust->getEditUrl(),
                    'created_at' => $cust->created_at->diffForHumans(),
                    'date_formatted' => $cust->created_at->format('M d, Y h:i A'),
                    'config' => $cust->config_json,
                ];
            });

        return response()->json([
            'success' => true,
            'designs' => $designs,
        ]);
    }

    /**
     * Delete a saved design.
     */
    public function destroy($id)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 401);
        }

        $cust = Customization::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $cust->delete();

        return response()->json([
            'success' => true,
            'message' => 'Design deleted successfully.',
        ]);
    }

    /**
     * Load an existing customization.
     */
    public function load($id)
    {
        $customization = Customization::with('product')->findOrFail($id);

        // Security check: private designs belong to user or public
        if ($customization->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this design.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'customization' => $customization,
        ]);
    }

    /**
     * Server-side Print Cost & Compatibility Calculator.
     */
    public function calculateCost(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:10000',
            'print_method' => 'required|string|in:screen,dtg,dtf,sublimation,embroidery',
            'print_locations' => 'required|integer|in:1,2',
            'product_color' => 'nullable|string',
            'is_within_bounds' => 'nullable|boolean',
            'estimated_dpi' => 'nullable|numeric',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $quantity = (int) $validated['quantity'];
        $locations = (int) $validated['print_locations'];
        $method = $validated['print_method'];
        $color = strtolower($validated['product_color'] ?? '#0f172a');
        $isWithinBounds = $validated['is_within_bounds'] ?? true;
        $dpi = $validated['estimated_dpi'] ?? 300;

        // Base Garment Cost + Selected Fabric Surcharge with Volume Discount
        $fabricSurcharge = 0.0;
        if (!empty($request->input('fabric_id'))) {
            $fab = ProductMaterial::find($request->input('fabric_id'));
            if ($fab) {
                $fabricSurcharge = (float) $fab->additional_cost;
            }
        }

        $baseUnitGarment = ((float) $product->base_price) + $fabricSurcharge;
        $volumeDiscountRate = 0.0;
        if ($quantity >= 100) {
            $volumeDiscountRate = 0.30;
        } elseif ($quantity >= 50) {
            $volumeDiscountRate = 0.22;
        } elseif ($quantity >= 30) {
            $volumeDiscountRate = 0.15;
        } elseif ($quantity >= 10) {
            $volumeDiscountRate = 0.08;
        }
        $discountedGarmentUnit = $baseUnitGarment * (1 - $volumeDiscountRate);

        // Method-specific Printing Cost per Unit
        $printCostPerUnit = 0;
        $setupFee = 0;

        switch ($method) {
            case 'screen':
                // Screen printing: setup fee split across qty + low per-unit rate
                $setupFee = $quantity >= 50 ? 300 : 600;
                $printCostPerUnit = (50 * $locations) + ($setupFee / $quantity);
                break;
            case 'dtg':
                // Direct-to-Garment: ৳160/location
                $printCostPerUnit = 160 * $locations;
                break;
            case 'dtf':
                // Direct-to-Film: ৳130/location
                $printCostPerUnit = 130 * $locations;
                break;
            case 'sublimation':
                // Sublimation: ৳110/location
                $printCostPerUnit = 110 * $locations;
                break;
            case 'embroidery':
                // Embroidery: setup digitizing ৳800 + ৳190/location
                $setupFee = 800;
                $printCostPerUnit = (190 * $locations) + ($setupFee / $quantity);
                break;
        }

        // Customization handling fee (film, quality check, trimming)
        $customizationUnitCost = 25.00;

        // Delivery Cost
        $deliveryCost = $quantity >= 50 ? 0.00 : 120.00;

        // Subtotal before platform margin
        $subtotal = ($discountedGarmentUnit + $printCostPerUnit + $customizationUnitCost) * $quantity;

        // Platform Fee (5%)
        $platformMargin = $subtotal * 0.05;

        // Grand Total & Unit Price
        $totalEstimated = $subtotal + $deliveryCost + $platformMargin;
        $unitPrice = $totalEstimated / $quantity;

        // Rule-Based Compatibility & Quality Checks
        $warnings = [];
        $recommendations = [];

        // 1. Boundary Check
        if (!$isWithinBounds) {
            $warnings[] = [
                'type' => 'critical',
                'title' => 'Artwork Outside Printable Area',
                'message' => 'Portions of your design exceed the 12" x 16" chest zone. Bleed edges will be trimmed during cutting and heat pressing.',
            ];
        }

        // 2. Sublimation vs Dark/Cotton Fabric
        $isDarkColor = in_array($color, ['#0f172a', '#1e1b4b', '#064e3b', '#881337', '#374151', 'black', 'navy']);
        if ($method === 'sublimation' && $isDarkColor) {
            $warnings[] = [
                'type' => 'warning',
                'title' => 'Sublimation Incompatible with Dark Fabric',
                'message' => 'Sublimation dyes require white or light polyester apparel to bond. For dark cotton hoodies or tees, switch to DTF (Direct to Film) or Screen Printing.',
            ];
        }

        // 3. Low Quantity Screen Printing
        if ($method === 'screen' && $quantity < 20) {
            $recommendations[] = [
                'type' => 'tip',
                'title' => 'Screen Setup Cost Advisory',
                'message' => 'Screen printing requires physical mesh screens. For orders under 20 units, DTF or DTG provides lower total cost and sharper photographic colors.',
            ];
        }

        // 4. Low Resolution Artwork
        if ($dpi < 180) {
            $warnings[] = [
                'type' => 'notice',
                'title' => 'Image Resolution Advisory',
                'message' => 'Your artwork resolution is estimated below 180 DPI. For razor-sharp commercial streetwear, we recommend uploading high-res PNG at 300 DPI.',
            ];
        }

        // 5. Embroidery Detail
        if ($method === 'embroidery' && $quantity < 30) {
            $recommendations[] = [
                'type' => 'tip',
                'title' => 'Embroidery Digitizing Setup',
                'message' => 'Embroidery involves an ৳800 digitizing setup. Ordering 30+ units significantly reduces unit embroidery cost.',
            ];
        }

        return response()->json([
            'success' => true,
            'calculation' => [
                'product_name' => $product->name,
                'quantity' => $quantity,
                'print_method' => strtoupper($method),
                'print_locations' => $locations,
                'garment_base_unit' => round($baseUnitGarment, 2),
                'volume_discount_percent' => round($volumeDiscountRate * 100),
                'garment_unit_discounted' => round($discountedGarmentUnit, 2),
                'printing_unit_cost' => round($printCostPerUnit, 2),
                'customization_unit_cost' => round($customizationUnitCost, 2),
                'delivery_cost' => round($deliveryCost, 2),
                'platform_margin' => round($platformMargin, 2),
                'total_estimated' => round($totalEstimated, 2),
                'unit_price' => round($unitPrice, 2),
            ],
            'warnings' => $warnings,
            'recommendations' => $recommendations,
        ]);
    }

    /**
     * Stream an Adobe Illustrator-compatible CMYK Vector (.ai) cut-and-sew print file.
     */
    public function exportAi(Request $request)
    {
        $frontCanvas = $request->input('front_canvas', []);
        if (is_string($frontCanvas)) {
            $frontCanvas = json_decode($frontCanvas, true) ?: [];
        }
        $backCanvas = $request->input('back_canvas', []);
        if (is_string($backCanvas)) {
            $backCanvas = json_decode($backCanvas, true) ?: [];
        }
        $leftSleeveCanvas = $request->input('left_sleeve_canvas', []);
        if (is_string($leftSleeveCanvas)) {
            $leftSleeveCanvas = json_decode($leftSleeveCanvas, true) ?: [];
        }
        $rightSleeveCanvas = $request->input('right_sleeve_canvas', []);
        if (is_string($rightSleeveCanvas)) {
            $rightSleeveCanvas = json_decode($rightSleeveCanvas, true) ?: [];
        }

        $title = $request->input('title', 'CampusDrop Custom Merch');
        $spec = [
            'title' => $title,
            'garment_type' => $request->input('garment_type', 'jersey'),
            'garment_size' => $request->input('garment_size', 'L'),
            'fabric_name' => $request->input('fabric_name', 'Pro Performance Fabric'),
            'color_mode' => $request->input('color_mode', 'gradient'),
            'product_color' => $request->input('product_color', '#0F172A'),
            'product_color_secondary' => $request->input('product_color_secondary', '#1D4ED8'),
            'gradient_angle' => $request->input('gradient_angle', 'diagonal'),
            'jersey_pattern' => $request->input('jersey_pattern', 'solid'),
            'jersey_accent_color' => $request->input('jersey_accent_color', '#06B6D4'),
            'collar_style' => $request->input('collar_style', 'vneck'),
            'collar_color' => $request->input('collar_color', '#0B132B'),
            'cuff_color' => $request->input('cuff_color', '#06B6D4'),
            'sleeve_stripe' => $request->boolean('sleeve_stripe', true),
            'sleeve_text' => $request->input('sleeve_text', ''),
            'front_canvas' => $frontCanvas,
            'back_canvas' => $backCanvas,
            'left_sleeve_canvas' => $leftSleeveCanvas,
            'right_sleeve_canvas' => $rightSleeveCanvas,
            'preview_front' => $request->input('preview_front'),
            'preview_back' => $request->input('preview_back'),
            'preview_left_sleeve' => $request->input('preview_left_sleeve'),
            'preview_right_sleeve' => $request->input('preview_right_sleeve'),
        ];

        $binary = AiPrintFileGenerator::generatePdfAiBinary($spec);
        $fileName = (Str::slug($title) ?: 'campusdrop_design') . '_' . strtoupper((string) $spec['garment_type']) . '_CMYK_PRINT.ai';

        return response($binary, 200, [
            'Content-Type' => 'application/postscript',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    /**
     * Decode base64 data URL and save as image file, or fallback to raw string.
     */
    private function storeBase64Image(?string $dataUrl, string $prefix): ?string
    {
        if (empty($dataUrl)) {
            return null;
        }

        if (!str_starts_with($dataUrl, 'data:image')) {
            return $dataUrl;
        }

        try {
            if (preg_match('/^data:image\/(\w+);base64,/', $dataUrl, $matches)) {
                $type = strtolower($matches[1]);
                if (!in_array($type, ['png', 'jpg', 'jpeg', 'webp', 'gif'])) {
                    $type = 'png';
                }
                $base64Data = substr($dataUrl, strpos($dataUrl, ',') + 1);
                $decoded = base64_decode($base64Data);
                if ($decoded !== false) {
                    $uploadDir = public_path('uploads/customizations');
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    $filename = $prefix . '_' . Auth::id() . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $type;
                    file_put_contents($uploadDir . '/' . $filename, $decoded);
                    return '/uploads/customizations/' . $filename;
                }
            }
        } catch (\Throwable $e) {
            // Silently fall back to storing data URL directly in LONGTEXT
        }

        return $dataUrl;
    }
}
