@extends('layouts.frontend')

@section('title', 'Your Profile')

@section('content')
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">👤 {{ $user->name }}'s Profile</h2>
    <a href="{{ route('profile.show') }}" class="btn btn-outline-primary btn-sm">Profile Show</a>
</div>


    {{-- Watch History --}}
    <h4 class="mt-4">👁️ Watch History</h4>
    <div class="row">
        @forelse ($history as $entry)
            <div class="col-6 col-sm-4 col-md-3 mb-3">
                <div class="card bg-dark text-white h-100">
                    <a href="{{ route('videos.show', ['video' => $entry->video_id, 'slug' => $entry->video->slug, 't' => $entry->position]) }}">
                        <img src="{{ asset('storage/' . $entry->video->thumbnail) }}" class="card-img-top" style="height: 120px; object-fit: cover;">
                    </a>
                    <div class="card-body p-2">
                        <h6 class="card-title small">{{ $entry->video->title }}</h6>
                        <small class="text-muted">At {{ gmdate('H:i:s', $entry->position) }}</small>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">No watch history yet.</p>
        @endforelse
    </div>

    {{-- Liked Videos --}}
    <h4 class="mt-5">❤️ Liked Videos</h4>
    <div class="row">
        @forelse ($likedVideos as $video)
            <div class="col-6 col-sm-4 col-md-3 mb-3">
                <div class="card bg-dark text-white h-100">
                    <a href="{{ route('videos.show', ['video' => $video->id, 'slug' => $video->slug]) }}">
                        <img src="{{ asset('storage/' . $video->thumbnail) }}" class="card-img-top" style="height: 120px; object-fit: cover;">
                    </a>
                    <div class="card-body p-2">
                        <h6 class="card-title small">{{ $video->title }}</h6>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">You haven’t liked any videos yet.</p>
        @endforelse
    </div>
</div>
@endsection
