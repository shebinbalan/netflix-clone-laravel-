@extends('admin-module.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Videos</h2>
        <a href="{{ route('admin.videos.create') }}" class="btn btn-primary">+ Add Video</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
    <thead>
        <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Thumbnail</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse($videos as $video)
        <tr>
            <td>{{ $video->title }}</td>
            <td>{{ $video->category->name ?? '—' }}</td>
            <td>
                <img src="{{ asset('storage/' . $video->thumbnail) }}" alt="Thumbnail" class="img-thumbnail" style="max-width: 100px;">
            </td>
            <td>
                <form action="{{ route('admin.videos.updateStatus', $video) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                        <option value="pending"  {{ $video->status == 'pending' ? 'selected' : '' }}>🕒 Pending</option>
                        <option value="approved" {{ $video->status == 'approved' ? 'selected' : '' }}>✅ Approved</option>
                        <option value="rejected" {{ $video->status == 'rejected' ? 'selected' : '' }}>❌ Rejected</option>
                    </select>
                </form>
            </td>
            <td>
                <a href="{{ route('admin.videos.edit', $video) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this?')">Delete</button>
                </form>
                <a class="btn btn-sm btn-success" href="{{ route('admin.videos.show', $video->id) }}">View</a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5">No videos found.</td>
        </tr>
    @endforelse
    </tbody>
</table>


    {{ $videos->links() }}
</div>
@endsection
