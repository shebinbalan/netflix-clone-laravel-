<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\Category;
use App\Models\Tag;

class BrowseController extends Controller
{
    public function index(Request $request)
    {
        $query = Video::with(['tags', 'category'])->latest();

        // 🔍 Search
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // 🎭 Genre
        if ($request->filled('genre')) {
            $query->where('genre', $request->genre);
        }

        // ✅ Filter: Only published videos
        $query->where(function ($q) {
            $q->whereNull('publish_at')
            ->orWhere('publish_at', '<=', now());
        });

        // 📂 Category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // 🏷️ Tag
        if ($request->filled('tag')) {
        $query->whereHas('tags', function ($q) use ($request) {
            $q->where('name', $request->tag);
        });
    }

        $videos = $query->with('tags')->latest()->paginate(12);

        // Filter dropdown data
        $genres     = Video::select('genre')->distinct()->pluck('genre');
        $categories = Category::all();
        $tags       = Tag::orderBy('name')->get();

        return view('browse.index', compact('videos', 'genres', 'categories', 'tags'));
    }
}
