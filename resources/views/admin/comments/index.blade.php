@extends('admin-module.app')

@section('content')
<h2>🗨️ Comments Moderation</h2>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 1rem;">
    <div class="btn-group">
        <a href="?filter=flagged" class="btn btn-sm btn-warning">Flagged</a>
        <a href="?filter=unapproved" class="btn btn-sm btn-danger">Unapproved</a>
        <a href="{{ route('admin.comments.index') }}" class="btn btn-sm btn-secondary">All</a>
    </div>

    <form method="GET">
        <input type="text" name="search" placeholder="Search comments..." value="{{ request('search') }}" class="form-control form-control-sm" style="width: 240px;">
    </form>
</div>

<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>User</th>
            <th>Video</th>
            <th>Comment</th>
            <th>Created at</th>
            <th>Status</th>          
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($comments as $comment)
            <tr>
                <td>{{ $comment->user->name }}</td>
                <td>{{ $comment->video->title }}</td>
                <td>{{ Str::limit($comment->body, 60) }}</td>
                <td>{{ $comment->created_at->diffForHumans() }}</td>
                <td>
                    @if(!$comment->is_approved)
                        <span class="badge bg-danger">Unapproved</span>
                    @endif
                    @if($comment->is_flagged)
                        <span class="badge bg-warning">Flagged</span>
                    @endif
                </td>
                <td>
                    {{-- Toggle Approve --}}
<form action="{{ route('admin.comments.approve', $comment) }}" method="POST" class="d-inline">
    @csrf @method('PATCH')
    <button class="btn btn-sm {{ $comment->is_approved ? 'btn-secondary' : 'btn-success' }}">
        {{ $comment->is_approved ? 'Unapprove' : 'Approve' }}
    </button>
</form>

{{-- Toggle Flag --}}
<form action="{{ route('admin.comments.flag', $comment) }}" method="POST" class="d-inline">
    @csrf @method('PATCH')
    <button class="btn btn-sm {{ $comment->is_flagged ? 'btn-secondary' : 'btn-warning' }}">
        {{ $comment->is_flagged ? 'Unflag' : 'Flag' }}
    </button>
</form>
                   
                    <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No comments found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $comments->links() }}
@endsection
