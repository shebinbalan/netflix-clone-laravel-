<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\View;
use App\Models\User;
class DashboardController extends Controller
{

    public function index()
{
    $mostViewed = Video::withCount('views')->orderBy('views_count', 'desc')->take(10)->get();
    $mostLiked  = Video::withCount('likes')->orderBy('likes_count','desc')->take(10)->get();
    $totalWatchTime = View::sum('duration'); // in seconds
    $activeUsers = User::whereHas('watchHistories')->count();

    // Cameras: views per day for chart
    $dailyViews = View::selectRaw('DATE(created_at) as day, COUNT(*) as count')
        ->groupBy('day')
        ->orderBy('day', 'asc')
        ->limit(30)
        ->get();

    return view('admin.dashboard', compact('mostViewed','mostLiked','totalWatchTime','activeUsers','dailyViews'));
}
   
}
