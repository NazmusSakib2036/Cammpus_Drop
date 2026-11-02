<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Design;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommunityDesignController extends Controller
{
    public function index(Request $request)
    {
        $query = Design::where('is_public', true)
            ->where('is_approved_for_sale', true)
            ->with(['user', 'club.university', 'product']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort')) {
            match ($request->sort) {
                'popular' => $query->orderBy('likes_count', 'desc'),
                'sales' => $query->orderBy('sales_count', 'desc'),
                'newest' => $query->latest(),
                default => $query->orderBy('likes_count', 'desc'),
            };
        } else {
            $query->orderBy('likes_count', 'desc');
        }

        $designs = $query->paginate(12)->withQueryString();

        return view('designs.index', compact('designs'));
    }

    public function show(string $slug)
    {
        $design = Design::where('slug', $slug)
            ->where('is_public', true)
            ->with(['user', 'club.university', 'product', 'comments.user', 'votes'])
            ->firstOrFail();

        $design->increment('views_count');

        $relatedDesigns = Design::where('is_public', true)
            ->where('id', '!=', $design->id)
            ->take(4)
            ->get();

        return view('designs.show', compact('design', 'relatedDesigns'));
    }
}

