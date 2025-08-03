@extends('layouts.frontend')

@section('title', 'My Watchlist')

@section('content')
<div class="container py-4">
    <h2>📺 My Watchlist</h2>
    <div class="row mt-4">
        @forelse ($videos as $video)
            <div class="col-6 col-sm-4 col-md-3 mb-4">
                <div class="card bg-dark text-white h-100">
                   <a href="{{ route('videos.show', ['video' => $video->id, 'slug' => $video->slug]) }}">
                        <img src="{{ asset('storage/' . $video->thumbnail) }}" class="card-img-top" alt="{{ $video->title }}">
                    </a>
                    <div class="card-body p-2">
                        <h6 class="card-title">{{ $video->title }}</h6>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-light">No videos in your watchlist yet.</p>
        @endforelse
    </div>
</div>
@endsection
