<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\Comment;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
class CommentController extends Controller
{
    use AuthorizesRequests;

    public function store(Request $request, Video $video)
{
    $data = $request->validate([
        'body' => 'required|string|max:1000',
        'rating' => 'nullable|integer|min:1|max:5',
    ]);

    $video->comments()->create([
        'user_id' => auth()->id(),
        'body' => $data['body'],
        'rating' => $data['rating'] ?? null,
    ]);

    return back()->with('success', 'Comment added.');
}
  

public function toggleLike(Comment $comment)
{
    $user = auth()->user();

    if ($comment->likes()->where('user_id', $user->id)->exists()) {
        $comment->likes()->detach($user->id);
    } else {
        $comment->likes()->attach($user->id);
    }

    return back();
}

public function edit(Comment $comment)
{
    $this->authorize('update', $comment);

    return view('comments.edit', compact('comment'));
}

public function update(Request $request, Comment $comment)
{
    $this->authorize('update', $comment);

    $data = $request->validate([
        'body' => 'required|string|max:1000',
        'rating' => 'nullable|integer|min:1|max:5',
    ]);

    $comment->update($data);

    return back()->with('success', 'Comment updated.');
}

public function destroy(Comment $comment)
{
    $this->authorize('delete', $comment);
    $comment->delete();
    return back()->with('success', 'Comment deleted!');
}
}
