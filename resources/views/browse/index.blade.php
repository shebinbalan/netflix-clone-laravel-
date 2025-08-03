@extends('layouts.frontend')

@section('title', 'Browse Videos')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Browse Videos</h2>

    {{-- Filter Form --}}
    <form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <input type="text" name="search" class="form-control" placeholder="Search by title..." value="{{ request('search') }}">
    </div>
    <div class="col-md-2">
        <select name="genre" class="form-select">
            <option value="">All Genres</option>
            @foreach ($genres as $genre)
                <option value="{{ $genre }}" {{ request('genre') == $genre ? 'selected' : '' }}>
                    {{ ucfirst($genre) }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="category" class="form-select">
            <option value="">All Categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="tag" class="form-select">
            <option value="">🏷️ All Tags</option>
            @foreach ($tags as $tag)
                <option value="{{ $tag->name }}" {{ request('tag') == $tag->name ? 'selected' : '' }}>
                    {{ $tag->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">🔎 Filter</button>
    </div>
</form>
    {{-- Video Grid --}}
    <div class="row">
        @forelse ($videos as $video)
            <div class="col-6 col-sm-4 col-md-3 mb-4">
                <div class="card bg-dark text-white h-100">
                    <a href="{{ route('videos.show', ['video' => $video->id, 'slug' => $video->slug]) }}">
                        <img src="{{ asset('storage/' . $video->thumbnail) }}" class="card-img-top" style="height: 120px; object-fit: cover;" alt="{{ $video->title }}">
                    </a>
                    <div class="card-body p-2">
                        <h6 class="card-title small">{{ $video->title }}</h6>
                        <p class="card-text text-muted small">{{ Str::limit($video->description, 40) }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p>No videos found.</p>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $videos->withQueryString()->links() }}
    </div>
</div>
@endsection
