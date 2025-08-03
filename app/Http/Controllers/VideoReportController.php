<?php

namespace App\Http\Controllers;
use App\Models\VideoReport;
use App\Models\Video;
use App\Models\User;
use Illuminate\Http\Request;

class VideoReportController extends Controller
{
    public function store(Request $request, Video $video)
{
    $request->validate(['reason' => 'required|min:5']);

    VideoReport::create([
        'video_id' => $video->id,
        'user_id' => auth()->id(),
        'reason' => $request->reason,
    ]);

    return back()->with('success', 'Video reported.');
}
}
