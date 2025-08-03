<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\Category;
use App\Models\WatchHistory;


class HomeController extends Controller
{
public function index(Request $request)
{
    $categoryId = $request->query('category');

    // 1. Base query using user preferences if not admin
    $query = Video::with('category')->where('status', 'approved');

    $user = auth()->user();
    if ($user && !$user->isAdmin()) {
        $preferences = $user->preferences ?? [];

        // Genre filter
        if (!empty($preferences['genres'])) {
            $genreCategoryIds = Category::whereIn('name', $preferences['genres'])->pluck('id');
            $query->whereIn('category_id', $genreCategoryIds);
        }

        // Age restriction filter
        if (!empty($preferences['age_restriction'])) {
            $ageMap = ['13+' => 13, '16+' => 16, '18+' => 18];
            $maxAge = $ageMap[$preferences['age_restriction']] ?? null;

            if ($maxAge !== null) {
                $query->where('age_rating', '<=', $maxAge);
            }
        }

        // Language filter
        if (!empty($preferences['language'])) {
            $query->where('language', $preferences['language']);
        }
    }

    // Optional category filter (applies even with preferences)
    if ($categoryId) {
        $query->where('category_id', $categoryId);
    }

    // 2. Sectional labels (also ensure only approved videos shown)
    $popularVideos = Video::where('label', 'popular')->where('status', 'approved')->take(12)->get();
    $trendingVideos = Video::where('status', 'approved')->orderBy('views', 'desc')->take(12)->get();
    $tvShows = Video::where('label', 'tv')->where('status', 'approved')->take(12)->get();
    $blockbusters = Video::where('label', 'blockbuster')->where('status', 'approved')->take(12)->get();
    $originals = Video::where('label', 'original')->where('status', 'approved')->take(12)->get();

    // 3. Category filters (optional: filter videos by status)
    $categories = Category::with(['videos' => function ($q) {
        $q->where('status', 'approved');
    }])->get();

    // 4. Continue watching
    $history = auth()->check()
        ? auth()->user()->watchHistories()->with(['video' => function ($q) {
            $q->where('status', 'approved');
        }])->latest()->take(12)->get()
        : collect();

    // 5. Final filtered videos
    $latestVideos = $query->latest()->take(12)->get();

    return view('home', compact(
        'latestVideos',
        'popularVideos',
        'trendingVideos',
        'tvShows',
        'blockbusters',
        'originals',
        'categories',
        'history'
    ));
}


}
