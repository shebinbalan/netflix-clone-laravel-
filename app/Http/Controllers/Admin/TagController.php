<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tag;

class TagController extends Controller
{
    public function index()
{
    $tags = Tag::all();
    return view('admin.tags.index', compact('tags'));
}

public function create()
{
    return view('admin.tags.create');
}

public function store(Request $request)
{
    $request->validate(['name' => 'required|unique:tags,name']);
    Tag::create($request->only('name'));
    return redirect()->route('admin.tags.index')->with('success', 'Tag created.');
}

public function edit(Tag $tag)
{
    return view('admin.tags.edit', compact('tag'));
}

public function update(Request $request, Tag $tag)
{
    $request->validate(['name' => 'required|unique:tags,name,' . $tag->id]);
    $tag->update($request->only('name'));
    return redirect()->route('admin.tags.index')->with('success', 'Tag updated.');
}

public function destroy(Tag $tag)
{
    $tag->delete();
    return redirect()->route('admin.tags.index')->with('success', 'Tag deleted.');
}
}
