<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\Tag;
use App\Models\User;
use App\Models\Category;
use App\Notifications\NewVideoInCategory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoController extends Controller
{
  public function index(Request $request)
{
    $query = Video::with('category')->latest();

    if ($request->filled('status') && in_array($request->status, ['pending', 'approved', 'rejected'])) {
        $query->where('status', $request->status);
    }

    $videos = $query->paginate(10);

    return view('admin.videos.index', compact('videos'));
}

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all(); // Add this
        return view('admin.videos.create', compact('categories', 'tags'));
    }

 public function store(Request $request)
{
    $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string',
        'category_id' => 'required|exists:categories,id',
        'label'       => 'nullable|string|max:50',
        'duration'    => 'nullable|numeric',
        'file'        => 'required|file|mimes:mp4',
        'thumbnail'   => 'nullable|image',
        'preview'     => 'nullable|file|mimes:mp4',
        'tags'        => 'nullable|array', // ✅
        'tags.*'      => 'exists:tags,id', // ✅
        'publish_at'  =>  'nullable',
    ]);

    $filePath     = $request->file('file')->store('videos', 'public');
    $thumbPath    = $request->file('thumbnail')?->store('thumbnails', 'public');
    $previewPath  = $request->file('preview')?->store('previews', 'public');

    $video = Video::create([
        'title'        => $request->title,
        'slug'         => Str::slug($request->title . '-' . uniqid()),
        'description'  => $request->description,
        'category_id'  => $request->category_id,
        'file_path'    => $filePath,
        'thumbnail'    => $thumbPath,
        'label'        => $request->label,
        'duration'     => $request->duration,
        'preview_path' => $previewPath,
        'nullable'=>$request->nullable,
    ]);

    // ✅ Attach Tags
    $video->tags()->sync($request->input('tags', []));

    // 🔔 Notify users
    $interestedUsers = User::whereHas('likedVideos', function ($q) use ($video) {
        $q->where('category_id', $video->category_id);
    })->get();

    foreach ($interestedUsers as $user) {
        $user->notify(new NewVideoInCategory($video));
    }

    return redirect()
        ->route('admin.videos.index')
        ->with('success', '🎬 Video uploaded and notifications sent!');
}


public function show(Video $video)
{
    return view('admin.videos.show', compact('video'));
}

    public function edit(Video $video)
    {
        $categories = Category::all();
        $tags = Tag::all(); // Add this
        return view('admin.videos.edit', compact('video', 'categories', 'tags'));
    }

    public function update(Request $request, Video $video)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'tags'        => 'nullable|array',       // ✅
        'tags.*'      => 'exists:tags,id',       // ✅
        
    ]);

    if ($request->hasFile('file')) {
        $video->file_path = $request->file('file')->store('videos', 'public');
    }

    if ($request->hasFile('thumbnail')) {
        $video->thumbnail = $request->file('thumbnail')->store('thumbnails', 'public');
    }
    if ($request->hasFile('preview')) {
    $path = $request->file('preview')->store('previews', 'public');
    $video->preview_path = $path;
}

    if ($request->title !== $video->title) {
    $video->slug = Str::slug($request->title . '-' . uniqid());
    }
    $video->update($request->only('title', 'description', 'category_id', 'label', 'duration','publish_at'));

    // ✅ Sync Tags
    $video->tags()->sync($request->input('tags', []));

    return redirect()->route('admin.videos.index')->with('success', 'Video updated!');
}

    public function destroy(Video $video)
    {
        $video->delete();
        return back()->with('success', 'Video deleted');
    }

    

    public function updateStatus(Video $video, Request $request)
{
    $request->validate([
        'status' => 'required|in:approved,rejected,pending'
    ]);

    $video->status = $request->status;
    $video->save();

    return redirect()->back()->with('success', 'Video status updated!');
}
}
