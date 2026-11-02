<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\Comment;
use App\Models\Design;
use App\Models\DesignVote;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClubController extends Controller
{
    /**
     * Public clubs directory.
     */
    public function index(Request $request)
    {
        $query = Club::where('is_verified', true)->with(['university', 'leader']);

        if ($request->filled('university_id')) {
            $query->where('university_id', $request->university_id);
        }

        $clubs = $query->paginate(9);
        $universities = University::where('is_active', true)->get();

        return view('clubs.index', compact('clubs', 'universities'));
    }

    /**
     * Public club detail page.
     */
    public function show(string $slug)
    {
        $club = Club::where('slug', $slug)
            ->with(['university', 'leader', 'members.user', 'designs', 'campaigns.product'])
            ->firstOrFail();

        return view('clubs.show', compact('club'));
    }

    /**
     * Club Representative Studio / Collaborative Hub.
     */
    public function workspace(string $slug)
    {
        $club = Club::where('slug', $slug)
            ->with(['university', 'leader', 'members.user', 'designs.votes', 'campaigns'])
            ->firstOrFail();

        $user = Auth::user();
        $isLeader = $club->leader_id === $user->id;
        $isMember = $club->members()->where('user_id', $user->id)->exists();

        return view('clubs.workspace', compact('club', 'isLeader', 'isMember'));
    }

    /**
     * Cast vote on a collaborative design.
     */
    public function vote(Request $request, Design $design)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Please sign in to vote.'], 401);
        }

        $validated = $request->validate([
            'vote_type' => 'required|in:up,down',
            'comment' => 'nullable|string|max:500',
        ]);

        $vote = DesignVote::updateOrCreate(
            ['design_id' => $design->id, 'user_id' => Auth::id()],
            ['vote_type' => $validated['vote_type'], 'comment' => $validated['comment'] ?? null]
        );

        // Update likes count on design
        $design->likes_count = $design->votes()->where('vote_type', 'up')->count();
        $design->save();

        return response()->json([
            'success' => true,
            'upvotes' => $design->upvotes_count,
            'downvotes' => $design->downvotes_count,
            'message' => 'Your vote has been recorded!',
        ]);
    }

    /**
     * Add comment to collaborative design.
     */
    public function addComment(Request $request, Design $design)
    {
        if (!Auth::check()) {
            return back()->with('error', 'Please sign in first.');
        }

        $validated = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        Comment::create([
            'user_id' => Auth::id(),
            'design_id' => $design->id,
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Comment posted to club design review.');
    }

    /**
     * Event Merchandise Planner Tool.
     */
    public function eventPlanner(Request $request)
    {
        $universities = University::where('is_active', true)->get();
        return view('clubs.event-planner', compact('universities'));
    }
}

