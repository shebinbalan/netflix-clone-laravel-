@extends('admin-module.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Video Details</h3>
        <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">← Back to List</a>
    </div>

    <div class="card shadow-sm">
        <div class="row g-0">
            <div class="col-md-4">
                @if ($video->thumbnail)
                    <img src="{{ asset('storage/' . $video->thumbnail) }}" class="img-fluid rounded-start" alt="{{ $video->title }}">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 100%; min-height: 200px;">
                        No Thumbnail
                    </div>
                @endif
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h4 class="card-title">{{ $video->title }}</h4>
                    <p class="card-text text-muted">
                        <strong>Category:</strong> {{ $video->category->name ?? '—' }}
                    </p>
                    <p class="card-text">
                        <strong>Description:</strong><br>
                        {{ $video->description ?? 'No description' }}
                    </p>
                    <p class="card-text">
                        <strong>Label:</strong> <span class="badge bg-info text-dark">{{ $video->label ?? '—' }}</span>
                    </p>
                    <p class="card-text">
                        <strong>Duration:</strong> {{ gmdate('i:s', $video->duration ?? 0) }}
                    </p>
                    <p class="card-text">
                        <strong>Uploaded At:</strong> {{ $video->created_at->format('Y-m-d H:i') }}
                    </p>

                    div class="mb-2">
                    @foreach($video->tags as $tag)
                        <span class="badge bg-secondary">{{ $tag->name }}</span>
                    @endforeach
                </div>

                    @if ($video->preview_path)
                        <div class="mt-3">
                            <strong>Preview:</strong>
                            <video src="{{ asset('storage/' . $video->preview_path) }}" controls muted class="w-100 mt-2" style="max-height: 200px;"></video>
                        </div>
                    @endif

                    <div class="mt-4">
                        <a href="{{ route('admin.videos.edit', $video->id) }}" class="btn btn-primary me-2">Edit</a>
                        <form action="{{ route('admin.videos.destroy', $video->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this video?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Delete</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
