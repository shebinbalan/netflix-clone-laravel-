<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;

class LikeController extends Controller
{
    public function toggle(Video $video)
    {
        $user = auth()->user();

        if ($user->likedVideos()->where('video_id', $video->id)->exists()) {
            $user->likedVideos()->detach($video->id);
        } else {
            $user->likedVideos()->attach($video->id);
        }

        return back();
    }
}
