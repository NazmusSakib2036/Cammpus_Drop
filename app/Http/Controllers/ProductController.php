<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\PricingService;
use App\Services\SizeRecommendationService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true)->with(['category', 'variants', 'materials']);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_asc' => $query->orderBy('base_price', 'asc'),
                'price_desc' => $query->orderBy('base_price', 'desc'),
                'newest' => $query->latest(),
                default => $query->orderBy('id', 'asc'),
            };
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load(['category', 'variants', 'materials', 'reviews.user', 'designs']);

        $relatedProducts = Product::where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    /**
     * Ajax endpoint: Smart Size Recommendation.
     */
    public function recommendSize(Request $request, SizeRecommendationService $sizeService)
    {
        $request->validate([
            'height' => 'required|numeric|min:120|max:230',
            'weight' => 'required|numeric|min:35|max:160',
            'fit' => 'nullable|in:slim,regular,oversized',
        ]);

        $result = $sizeService->recommendSize(
            (float) $request->height,
            (float) $request->weight,
            $request->fit ?? 'regular'
        );

        return response()->json($result);
    }

    /**
     * Ajax endpoint: Dynamic Bulk Price Estimator.
     */
    public function estimatePrice(Request $request, PricingService $pricingService)
    {
        $request->validate([
            'base_price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'print_method' => 'nullable|string',
            'front_print' => 'nullable|boolean',
            'back_print' => 'nullable|boolean',
            'sleeve_print' => 'nullable|boolean',
            'material_addon' => 'nullable|numeric',
        ]);

        $breakdown = $pricingService->calculateBreakdown(
            (float) $request->base_price,
            (int) $request->quantity,
            $request->print_method ?? 'dtf',
            $request->boolean('front_print', true),
            $request->boolean('back_print', false),
            $request->boolean('sleeve_print', false),
            (float) ($request->material_addon ?? 0)
        );

        return response()->json($breakdown);
    }
}

