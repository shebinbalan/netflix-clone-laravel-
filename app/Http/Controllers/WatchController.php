<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\WatchHistory;
use App\Models\View; // ✅ Make sure View model is imported
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WatchController extends Controller
{
    

   public function show(Video $video, $slug = null)
{
    // ❌ Block unapproved videos (for non-admins)
    if ($video->status !== 'approved') {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'This video is not available.');
        }
    }

    // ✅ Save watch history and views
    if (Auth::check()) {
        WatchHistory::updateOrCreate(
            ['user_id' => Auth::id(), 'video_id' => $video->id],
            ['watched_at' => now()]
        );

        View::create([
            'video_id' => $video->id,
            'user_id' => Auth::id(),
        ]);
    }

    $history = auth()->check()
        ? auth()->user()->watchHistories()->where('video_id', $video->id)->first()
        : null;

    $relatedVideos = Video::where('id', '!=', $video->id)
        ->where('status', 'approved') // ✅ Only show approved related videos
        ->where(function ($query) use ($video) {
            $query->where('category_id', $video->category_id)
                  ->orWhere('genre', $video->genre);
        })
        ->take(8)
        ->get();

    return view('videos.show', compact('video', 'history', 'relatedVideos'));
}
    // Save watch progress (e.g., via AJAX)
    public function saveProgress(Request $request, Video $video)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // Save watch position
        WatchHistory::updateOrCreate(
            ['user_id' => auth()->id(), 'video_id' => $video->id],
            [
                'position' => $request->position,
                'watched_at' => now(),
            ]
        );

        // Update latest view record with duration (optional)
        $latestView = View::where('user_id', auth()->id())
            ->where('video_id', $video->id)
            ->latest()
            ->first();

        if ($latestView) {
            $latestView->update([
                'duration' => (int) $request->position,
            ]);
        }

        return response()->json(['success' => true]);
    }
}
