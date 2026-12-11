<?php

namespace App\Http\Controllers;

use App\Models\AiCredit;
use App\Models\AiGeneration;
use App\Models\Category;
use App\Models\Design;
use App\Models\Product;
use App\Services\AiDesignService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AiStudioController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->get();
        $products = Product::where('is_active', true)->where('is_customizable', true)->get();

        $user = Auth::user();
        $userCredits = 25;
        $recentGenerations = collect();

        if ($user) {
            $credit = $user->aiCredit;
            if (!$credit) {
                $credit = AiCredit::create([
                    'user_id' => $user->id,
                    'balance' => 25,
                    'total_used' => 0,
                    'tier' => 'standard',
                ]);
            }
            $userCredits = $credit->balance;
            $recentGenerations = AiGeneration::where('user_id', $user->id)->latest()->take(6)->get();
        }

        $geminiKey = trim((string) (\App\Models\Setting::get('gemini_api_key', '') ?: env('GEMINI_API_KEY', '')));
        $geminiEnabled = (bool) \App\Models\Setting::get('gemini_api_enabled', true);
        $geminiReady = $geminiEnabled && $geminiKey !== '';
        $productMap = $products->mapWithKeys(fn ($p) => [strtolower((string) ($p->default_model_type ?: 'tshirt')) => $p->id])->toArray();

        return view('ai-studio.index', compact('categories', 'products', 'userCredits', 'recentGenerations', 'geminiReady', 'productMap'));
    }

    /**
     * Handle Text-to-Design Generation.
     */
    public function generate(Request $request, AiDesignService $aiService)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please sign in to generate AI merchandise artwork.',
                'redirect' => route('login'),
            ], 401);
        }

        $validated = $request->validate([
            'prompt' => 'required|string|min:3|max:500',
            'category' => 'nullable|string',
            'style' => 'nullable|string',
            'primary_color' => 'nullable|string',
            'secondary_color' => 'nullable|string',
            'complexity' => 'nullable|string',
            'theme' => 'nullable|string',
        ]);

        $result = $aiService->generateDesign(Auth::user(), $validated);

        return response()->json($result);
    }

    /**
     * AI Assistant advice endpoint (slogans, palettes, fonts).
     */
    public function getAdvice(Request $request, AiDesignService $aiService)
    {
        $clubName = $request->input('club_name', 'University Tech Club');
        $theme = $request->input('theme', 'Innovation');
        $category = $request->input('category', 'hoodie');

        $advice = $aiService->getAiAssistantAdvice($clubName, $theme, $category);

        return response()->json([
            'success' => true,
            'advice' => $advice,
        ]);
    }

    /**
     * AI Club Merchandise Package Generator.
     */
    public function generateClubPackage(Request $request, AiDesignService $aiService)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Please sign in first.'], 401);
        }

        $validated = $request->validate([
            'club_name' => 'required|string|max:100',
            'university' => 'required|string|max:100',
            'event_name' => 'nullable|string|max:100',
            'theme' => 'nullable|string|max:100',
            'primary_color' => 'nullable|string',
            'secondary_color' => 'nullable|string',
        ]);

        $prompt = sprintf(
            "%s %s official merchandise emblem for %s. Theme: %s. Emphasize university spirit and technical excellence.",
            $validated['university'],
            $validated['club_name'],
            $validated['event_name'] ?? 'Annual Meet 2026',
            $validated['theme'] ?? 'Heritage & Innovation'
        );

        $result = $aiService->generateDesign(Auth::user(), [
            'prompt' => $prompt,
            'category' => 'hoodie',
            'style' => 'Cyberpunk / Futuristic',
            'primary_color' => $validated['primary_color'] ?? '#7C3AED',
            'secondary_color' => $validated['secondary_color'] ?? '#06B6D4',
            'theme' => $validated['theme'] ?? 'Campus Identity',
        ]);

        return response()->json($result);
    }

    /**
     * Save generated AI concept as a public design in the community.
     */
    public function publishAsDesign(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Please sign in first.'], 401);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'preview_image' => 'required|string',
            'product_id' => 'nullable|exists:products,id',
            'description' => 'nullable|string',
        ]);

        $design = Design::create([
            'user_id' => Auth::id(),
            'product_id' => $validated['product_id'] ?? null,
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . rand(100, 999),
            'description' => $validated['description'] ?? 'Created with CampusDrop AI Studio.',
            'preview_image' => $validated['preview_image'],
            'print_file_url' => $validated['preview_image'],
            'is_public' => true,
            'is_approved_for_sale' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Artwork published to Campus Community Designs!',
            'design_url' => route('designs.show', $design->slug),
        ]);
    }
}

