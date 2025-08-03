@extends('layouts.frontend')

@section('title', 'Your Profile')

@section('content')
<h2 class="text-xl font-semibold mb-4">Notifications</h2>

    @forelse ($notifications as $notification)
        <div class="p-4 bg-white rounded shadow mb-3">
            {{ $notification->data['message'] }}
            @if(isset($notification->data['video_id']))
                <a href="{{ route('videos.show', $notification->data['video_id']) }}" class="text-blue-500 ml-2">Watch</a>
            @endif
        </div>
    @empty
        <p>No new notifications.</p>
    @endforelse

    @endsection