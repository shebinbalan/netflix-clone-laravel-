<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;

class WatchlistController extends Controller
{
    public function toggle(Video $video)
{
    $user = auth()->user();

    if ($user->watchlist()->where('video_id', $video->id)->exists()) {
        $user->watchlist()->detach($video->id);
        return response()->json(['status' => 'removed']);
    } else {
        $user->watchlist()->attach($video->id);
        return response()->json(['status' => 'added']);
    }
}

public function index()
{
    $videos = auth()->user()->watchlist()->latest()->get();
    return view('watchlist.index', compact('videos'));
}
}
