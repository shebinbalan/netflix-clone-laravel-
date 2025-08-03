@extends('layouts.frontend')

@section('title', $video->title)

@section('content')
@php
    $position = request()->query('t') ?? ($history->position ?? 0);
@endphp

<div class="container py-4">
    {{-- Title --}}
    <h2 class="mb-3">{{ $video->title }}</h2>

    {{-- Continue Watching button --}}
    @if ($position > 0)
       <a href="{{ route('videos.show', ['video' => $video->id, 'slug' => $video->slug, 't' => $position]) }}" class="btn btn-warning mb-3">
            ▶️ Continue Watching from {{ gmdate('H:i:s', $position) }}
        </a>
    @endif

    {{-- Responsive Video Player --}}
    <div class="ratio ratio-16x9 mb-3">
        <video id="video-player" controls>
            <source src="{{ asset('storage/' . $video->file_path) }}" type="video/mp4">
            
            {{-- Optional subtitle track --}}
            @if ($video->subtitle_path)
                <track label="English" kind="subtitles" srclang="en" src="{{ asset('storage/' . $video->subtitle_path) }}" default>
            @endif
            
            Your browser does not support the video tag.
        </video>
    </div>

    {{-- Playback Speed Controls --}}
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
    <div class="bg-dark p-3 rounded">
        <h5>Description</h5>
        <p class="text-light">{{ $video->description }}</p>
    </div>

    {{-- Up Next Suggestions --}}
    @if (!empty($relatedVideos) && $relatedVideos->count())
        <div class="mt-5">
            <h4>Up Next</h4>
            <div class="row">
                @foreach($relatedVideos as $next)
                    <div class="col-md-3 mb-4">
                        <div class="card bg-dark text-white h-100">
                            <a href="{{ route('videos.show', ['video' => $next->id, 'slug' => $next->slug]) }}">
                                <img src="{{ asset('storage/' . $next->thumbnail) }}" class="card-img-top" alt="{{ $next->title }}">
                            </a>
                            <div class="card-body">
                                <h6 class="card-title">{{ $next->title }}</h6>
                                <p class="card-text small">{{ Str::limit($next->description, 60) }}</p>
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
    const video = document.getElementById('video-player');
    let saveInterval;

    // Restore previous position
    video.addEventListener('loadedmetadata', () => {
        video.currentTime = {{ $position }};
    });

    // Track progress every 5 seconds
    video.addEventListener('play', () => {
        saveInterval = setInterval(() => {
            fetch("{{ route('watch.progress', $video->id) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({
                    position: Math.floor(video.currentTime)
                })
            });
        }, 5000);
    });

    ['pause', 'ended'].forEach(event =>
        video.addEventListener(event, () => clearInterval(saveInterval))
    );

    // Playback Speed Change
    document.getElementById('speedControl').addEventListener('change', function () {
        video.playbackRate = parseFloat(this.value);
    });
</script>
@endauth
