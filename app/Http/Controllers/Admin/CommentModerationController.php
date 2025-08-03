<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Comment;
class CommentModerationController extends Controller
{
    public function index(Request $request)
    {
        $comments = Comment::latest()
            ->when($request->filter === 'flagged', fn($q) => $q->where('is_flagged', true))
            ->when($request->filter === 'unapproved', fn($q) => $q->where('is_approved', false))
            ->with('user', 'video')
            ->when($request->search, fn($q) => 
            $q->whereHas('user', fn($q2) => $q2->where('name', 'like', "%{$request->search}%"))
            ->orWhere('body', 'like', "%{$request->search}%")
            )->paginate(20);

        return view('admin.comments.index', compact('comments'));
    }

   public function approve(Comment $comment)
{
    $comment->update(['is_approved' => !$comment->is_approved]);
    return back()->with('success', 'Approval status updated.');
}

public function flag(Comment $comment)
{
    $comment->update(['is_flagged' => !$comment->is_flagged]);
    return back()->with('success', 'Flag status updated.');
}

    public function destroy(Comment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Comment deleted.');
    }
}
