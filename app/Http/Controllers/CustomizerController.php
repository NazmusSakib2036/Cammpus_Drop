<?php

namespace App\Http\Controllers;

use App\Models\Customization;
use App\Models\Design;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomizerController extends Controller
{
    /**
     * Show the 3D Customizer Studio.
     */
    public function index(Request $request)
    {
        $products = Product::where('is_active', true)->where('is_customizable', true)->get();

        $selectedProductId = $request->query('product_id', $products->first()?->id);
        $selectedProduct = Product::with(['variants', 'materials'])->find($selectedProductId) ?? $products->first();

        // Optional design preloaded
        $preloadedDesign = null;
        if ($request->filled('design_id')) {
            $preloadedDesign = Design::find($request->design_id);
        }

        // Optional preloaded artwork from AI Studio
        $importedArtwork = $request->query('imported_artwork');
        $importedTitle = $request->query('imported_title', 'AI Generated Merch');

        return view('customizer.studio', compact(
            'products',
            'selectedProduct',
            'preloadedDesign',
            'importedArtwork',
            'importedTitle'
        ));
    }

    /**
     * Save user customization to database.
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
            'title' => 'required|string|max:255',
            'config_json' => 'required|array',
            'preview_front' => 'nullable|string',
            'preview_back' => 'nullable|string',
            'design_id' => 'nullable|exists:designs,id',
        ]);

        $customization = Customization::create([
            'user_id' => Auth::id(),
            'product_id' => $validated['product_id'],
            'design_id' => $validated['design_id'] ?? null,
            'title' => $validated['title'],
            'config_json' => $validated['config_json'],
            'preview_front' => $validated['preview_front'] ?? null,
            'preview_back' => $validated['preview_back'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your 3D design has been saved to your account!',
            'customization_id' => $customization->id,
            'redirect_url' => route('dashboard.customizations'),
        ]);
    }
}

