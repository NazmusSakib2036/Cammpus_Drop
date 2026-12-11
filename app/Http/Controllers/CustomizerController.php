<?php

namespace App\Http\Controllers;

use App\Models\Customization;
use App\Models\Design;
use App\Models\Product;
use App\Services\AiPrintFileGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomizerController extends Controller
{
    /**
     * Show the 3D Customizer Studio.
     */
    public function index(Request $request)
    {
        $products = Product::with(['variants', 'materials'])
            ->where('is_active', true)
            ->where('is_customizable', true)
            ->get();

        $selectedProductId = $request->query('product_id', $products->first()?->id);
        $selectedProduct = $products->firstWhere('id', (int) $selectedProductId) ?? $products->first();

        $preloadedDesign = null;
        if ($request->filled('design_id')) {
            $preloadedDesign = Design::find($request->design_id);
        }

        $preloadedCustomization = null;
        if ($request->filled('customization_id') && Auth::check()) {
            $preloadedCustomization = Customization::where('user_id', Auth::id())->find($request->customization_id);
            if ($preloadedCustomization && $preloadedCustomization->product) {
                $selectedProduct = $preloadedCustomization->product;
            }
        }

        $importedArtwork = $request->query('imported_artwork');
        $importedTitle = $request->query('imported_title', 'Campus Custom 3D Drop');

        $productsCatalog = $products->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'model_type' => $p->default_model_type ?: 'hoodie',
                'base_price' => (float) $p->base_price,
                'materials' => $p->materials->map(fn ($m) => [
                    'id' => $m->id,
                    'name' => $m->name,
                    'price_modifier' => (float) ($m->price_modifier ?? 0),
                ])->values(),
            ];
        })->values();

        return view('customizer.studio', compact(
            'products',
            'productsCatalog',
            'selectedProduct',
            'preloadedDesign',
            'preloadedCustomization',
            'importedArtwork',
            'importedTitle'
        ));
    }

    /**
     * Save 3D customization + generate .AI production file for orders/admin inspection.
     */
    public function save(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please sign in to save your 3D customization.',
                'redirect' => route('login'),
            ], 401);
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'customization_id' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'config_json' => 'required|array',
            'preview_front' => 'nullable|string',
            'preview_back' => 'nullable|string',
            'preview_left_sleeve' => 'nullable|string',
            'preview_right_sleeve' => 'nullable|string',
            'design_id' => 'nullable|exists:designs,id',
        ]);

        $cfg = $validated['config_json'];
        $frontUrl = $this->storeBase64Image($validated['preview_front'] ?? ($cfg['preview_front_layer'] ?? null), '3d_front');
        $backUrl = $this->storeBase64Image($validated['preview_back'] ?? ($cfg['preview_back_layer'] ?? null), '3d_back');
        $leftSleeveUrl = $this->storeBase64Image($validated['preview_left_sleeve'] ?? ($cfg['preview_left_sleeve_layer'] ?? null), '3d_lsleeve');
        $rightSleeveUrl = $this->storeBase64Image($validated['preview_right_sleeve'] ?? ($cfg['preview_right_sleeve_layer'] ?? null), '3d_rsleeve');

        $normalizedCfg = array_merge($cfg, [
            'garment_type' => $cfg['productType'] ?? ($cfg['garment_type'] ?? 'hoodie'),
            'product_color' => $cfg['product_color'] ?? ($cfg['garmentColor'] ?? '#0F172A'),
            'product_color_secondary' => $cfg['product_color_secondary'] ?? '#1D4ED8',
            'color_mode' => $cfg['color_mode'] ?? 'gradient',
            'gradient_angle' => $cfg['gradient_angle'] ?? 'diagonal',
            'jersey_pattern' => $cfg['jersey_pattern'] ?? 'solid',
            'jersey_accent_color' => $cfg['jersey_accent_color'] ?? '#06B6D4',
            'garment_size' => $cfg['garment_size'] ?? 'L',
            'fabric_name' => $cfg['fabric_name'] ?? 'Standard Campus Grade',
            'preview_left_sleeve' => $leftSleeveUrl,
            'preview_right_sleeve' => $rightSleeveUrl,
        ]);

        unset(
            $normalizedCfg['preview_front_layer'],
            $normalizedCfg['preview_back_layer'],
            $normalizedCfg['preview_left_sleeve_layer'],
            $normalizedCfg['preview_right_sleeve_layer'],
            $normalizedCfg['snapshot']
        );

        try {
            $normalizedCfg['ai_print_file'] = AiPrintFileGenerator::saveAiFileForSpec([
                'title' => $validated['title'],
                'garment_type' => $normalizedCfg['garment_type'],
                'garment_size' => $normalizedCfg['garment_size'],
                'fabric_name' => $normalizedCfg['fabric_name'],
                'color_mode' => $normalizedCfg['color_mode'],
                'product_color' => $normalizedCfg['product_color'],
                'product_color_secondary' => $normalizedCfg['product_color_secondary'],
                'gradient_angle' => $normalizedCfg['gradient_angle'],
                'jersey_pattern' => $normalizedCfg['jersey_pattern'],
                'jersey_accent_color' => $normalizedCfg['jersey_accent_color'],
                'collar_style' => $normalizedCfg['collar_style'] ?? 'vneck',
                'collar_color' => $normalizedCfg['collar_color'] ?? '#0B132B',
                'cuff_color' => $normalizedCfg['cuff_color'] ?? $normalizedCfg['jersey_accent_color'],
                'preview_front' => $frontUrl,
                'preview_back' => $backUrl,
                'preview_left_sleeve' => $leftSleeveUrl,
                'preview_right_sleeve' => $rightSleeveUrl,
            ], '3d_custom');
        } catch (\Throwable) {
        }

        $customization = null;
        if (!empty($validated['customization_id'])) {
            $customization = Customization::where('user_id', Auth::id())->find($validated['customization_id']);
        }

        if ($customization) {
            $customization->update([
                'product_id' => $validated['product_id'],
                'design_id' => $validated['design_id'] ?? $customization->design_id,
                'title' => $validated['title'],
                'config_json' => $normalizedCfg,
                'preview_front' => $frontUrl ?: $customization->preview_front,
                'preview_back' => $backUrl ?: $customization->preview_back,
            ]);
        } else {
            $customization = Customization::create([
                'user_id' => Auth::id(),
                'product_id' => $validated['product_id'],
                'design_id' => $validated['design_id'] ?? null,
                'title' => $validated['title'],
                'config_json' => $normalizedCfg,
                'preview_front' => $frontUrl,
                'preview_back' => $backUrl,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Your 3D design has been saved with a CMYK production sheet!',
            'customization_id' => $customization->id,
            'ai_print_file' => $normalizedCfg['ai_print_file'] ?? null,
            'redirect_url' => route('dashboard.customizations'),
        ]);
    }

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
                if (!in_array($type, ['png', 'jpg', 'jpeg', 'webp', 'gif'], true)) {
                    $type = 'png';
                }
                $decoded = base64_decode(substr($dataUrl, strpos($dataUrl, ',') + 1));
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
        } catch (\Throwable) {
        }

        return $dataUrl;
    }
}
