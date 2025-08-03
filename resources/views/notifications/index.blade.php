@extends('layouts.frontend')

@section('content')
<div class="container">
    <h3>🔔 Your Notifications</h3>
    <ul class="list-group mt-3">
        @forelse ($notifications as $notification)
            @php
                $video = \App\Models\Video::find($notification->data['video_id']);
            @endphp
            @if ($video)
                <li class="list-group-item">
                    <a href="{{ route('videos.show', ['video' => $video->id, 'slug' => $video->slug]) }}">
                        {{ $notification->data['message'] }}
                    </a>
                    <small class="text-muted float-end">{{ $notification->created_at->diffForHumans() }}</small>
                </li>
            @else
                <li class="list-group-item text-muted">
                    [Missing video] {{ $notification->data['message'] }}
                </li>
            @endif
        @empty
            <li class="list-group-item text-muted">No notifications yet.</li>
        @endforelse
    </ul>

    <div class="mt-3">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
