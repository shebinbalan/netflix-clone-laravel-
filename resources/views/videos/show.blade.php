@extends('layouts.frontend')

@section('title', $video->title)

@section('meta')
    <meta name="description" content="{{ Str::limit($video->description, 150) }}">
    <meta property="og:title" content="{{ $video->title }}">
    <meta property="og:description" content="{{ Str::limit($video->description, 150) }}">
    <meta property="og:image" content="{{ asset('storage/' . $video->thumbnail) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="video.other">
    <meta name="twitter:card" content="summary_large_image">
@endsection


@section('content')
@php
    $position = request()->query('t') ?? ($history->position ?? 0);
@endphp

<div class="container py-4">
    {{-- Title --}}
    <h2 class="mb-3">{{ $video->title }}</h2>

    {{-- Continue Watching --}}
    @if ($position > 0)
        <a href="{{ route('videos.show', ['video' => $video->id, 'slug' => $video->slug, 't' => $entry->position]) }}" class="btn btn-warning mb-3">
            ▶️ Continue Watching from {{ gmdate('H:i:s', $position) }}
        </a>
    @endif

    {{-- Watchlist Toggle --}}
    @auth
        <button class="btn btn-sm btn-outline-light toggle-watchlist mb-3" data-id="{{ $video->id }}">
            ❤️ Add to Watchlist
        </button>
    @endauth
@auth
<form method="POST" action="{{ route('videos.like', $video->id) }}">
    @csrf
    <button class="btn btn-sm {{ auth()->user()->likedVideos->contains($video->id) ? 'btn-danger' : 'btn-outline-light' }}">
        ❤️ {{ auth()->user()->likedVideos->contains($video->id) ? 'Unlike' : 'Like' }}
    </button>
</form>
@endauth

    <!-- {{-- Dark Mode Toggle --}}
    <button id="darkToggle" class="btn btn-outline-secondary btn-sm float-end mb-3">
        🌙 Dark Mode
    </button> -->

    {{-- Video Player --}}
    <div class="ratio ratio-16x9 mb-3">
        <video id="video-player" controls>
            <source src="{{ asset('storage/' . $video->file_path) }}" type="video/mp4">
            @if ($video->subtitle_path)
                <track label="English" kind="subtitles" srclang="en" src="{{ asset('storage/' . $video->subtitle_path) }}" default>
            @endif
            Your browser does not support the video tag.
        </video>
    </div>

    {{-- Playback Speed --}}
    <div class="mb-3">
        <label for="speedControl" class="form-label">Playback Speed</label>
        <select id="speedControl" class="form-select" style="max-width: 200px;">
            <option value="0.5">0.5x</option>
            <option value="0.75">0.75x</option>
            <option value="1" selected>Normal</option>
            <option value="1.25">1.25x</option>
            <option value="1.5">1.5x</option>
            <option value="2">2x</option>
        </select>
    </div>

    {{-- Description --}}
    <div class="bg-dark p-3 rounded text-light">
        <h5>Description</h5>
        <p>{{ $video->description }}</p>
    </div>

    {{-- Tags --}}
@if($video->tags->count())
    <div class="mt-2">
        <h6>Tags:</h6>
        @foreach($video->tags as $tag)
            <a href="{{ route('browse.index', ['tag' => $tag->name]) }}" class="badge bg-info text-dark me-1">
                #{{ $tag->name }}
            </a>
        @endforeach
    </div>
@endif

<!-- Add below video player -->
<div class="my-3">
    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" class="btn btn-sm btn-primary">📘 Share</a>
    <a href="https://wa.me/?text={{ urlencode(request()->fullUrl()) }}" target="_blank" class="btn btn-sm btn-success">📱 WhatsApp</a>
    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}" target="_blank" class="btn btn-sm btn-info">🐦 Tweet</a>
</div>
     {{-- Report Video Form --}}
    @auth
    <form action="{{ route('videos.report', $video) }}" method="POST" class="mt-2">
        @csrf
        <textarea name="reason" rows="2" class="form-control mb-2" placeholder="Report reason..."></textarea>
        <button class="btn btn-sm btn-danger">🚫 Report Video</button>
    </form>
    @endauth

{{-- Comments Section --}}
<div class="mt-5">
    <h4>Comments</h4>

    @auth
        <form action="{{ route('comments.store', ['video' => $video->id, 'slug' => $video->slug]) }}" method="POST">
            @csrf
            <textarea name="body" class="form-control mb-2" rows="2" placeholder="Leave a comment..."></textarea>
            <button type="submit" class="btn btn-primary btn-sm">Post</button>
        </form>
    @else
        <p><a href="{{ route('login') }}">Log in</a> to comment.</p>
    @endauth

    <hr>

    @foreach($video->comments as $comment)
    <div class="mb-3 p-2 border rounded">
        <strong>{{ $comment->user->name }}</strong>
        <span class="text-warning">
            @for ($i = 1; $i <= 5; $i++)
                <i class="fa{{ $i <= $comment->rating ? 's' : 'r' }} fa-star"></i>
            @endfor
        </span>
        <p>{{ $comment->body }}</p>
        <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>

        <form action="{{ route('comments.like', $comment->id) }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-sm btn-outline-primary">
                ❤️ {{ $comment->likes->count() }}
            </button>
        </form>

        @if(auth()->id() === $comment->user_id)
            <a href="{{ route('comments.edit', $comment->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
        @endif
    </div>
@endforeach
</div>
    {{-- Up Next --}}
    @if (!empty($relatedVideos) && $relatedVideos->count())
        <div class="mt-5">
            <h4>Up Next</h4>
            {{-- Autoplay hidden link --}}
           <a href="{{ route('videos.show', ['video' => $relatedVideos->first()->id, 'slug' => $relatedVideos->first()->slug]) }}" class="up-next-link d-none"></a>

            <div class="row">
                @foreach($relatedVideos as $next)
                    <div class="col-6 col-sm-4 col-md-3 mb-4">
                        <div class="card bg-dark text-white h-100">
                            <a href="{{ route('videos.show', ['video' => $next->id, 'slug' => $next->slug]) }}">
                                <img src="{{ asset('storage/' . $next->thumbnail) }}" class="card-img-top" style="height: 120px; object-fit: cover;" alt="{{ $next->title }}">
                            </a>
                            <div class="card-body p-2">
                                <h6 class="card-title small">{{ $next->title }}</h6>
                                <p class="card-text text-muted small">{{ Str::limit($next->description, 40) }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

   
</div>
@endsection

@auth
<script>
document.addEventListener('DOMContentLoaded', () => {
    const video = document.getElementById('video-player');
    const speedControl = document.getElementById('speedControl');
    const darkToggle = document.getElementById('darkToggle');
    const watchlistButton = document.querySelector('.toggle-watchlist');
    const progressBar = document.getElementById('watch-progress-bar');
    let saveInterval;

    if (!video) return;

    // Set previous position
    video.addEventListener('loadedmetadata', () => {
        video.currentTime = {{ $position }};
        const savedVolume = localStorage.getItem('videoVolume');
        if (savedVolume) video.volume = parseFloat(savedVolume);
    });

    // Save position every 5 sec
    video.addEventListener('play', () => {
        saveInterval = setInterval(() => {
            fetch("{{ route('watch.progress', $video->id) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ position: Math.floor(video.currentTime) })
            });
        }, 5000);
    });

    ['pause', 'ended'].forEach(event => {
        video.addEventListener(event, () => clearInterval(saveInterval));
    });

    // Playback speed change
    speedControl?.addEventListener('change', () => {
        video.playbackRate = parseFloat(speedControl.value);
    });

    // Save volume
    video.addEventListener('volumechange', () => {
        localStorage.setItem('videoVolume', video.volume);
    });

    // Auto play next
    video.addEventListener('ended', () => {
        const next = document.querySelector('.up-next-link');
        if (next) {
            window.location.href = next.href;
        }
    });

    // Watchlist toggle
    watchlistButton?.addEventListener('click', () => {
        const videoId = watchlistButton.dataset.id;
        fetch(`/watchlist/toggle/${videoId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'added') {
                watchlistButton.textContent = '✅ In Watchlist';
                watchlistButton.classList.remove('btn-outline-light');
                watchlistButton.classList.add('btn-success');
            } else {
                watchlistButton.textContent = '❤️ Add to Watchlist';
                watchlistButton.classList.remove('btn-success');
                watchlistButton.classList.add('btn-outline-light');
            }
        });
    });

    // Dark Mode
    darkToggle?.addEventListener('click', () => {
        document.body.classList.toggle('bg-dark');
        document.body.classList.toggle('text-white');
    });
});
</script>
@endauth
