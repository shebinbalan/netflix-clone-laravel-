@extends('layouts.frontend')

@section('title', 'Home')

@section('content')

@if($history->isNotEmpty())
    <h3 class="mt-5 mb-4">Continue Watching</h3>
    <div class="video-grid">
        @foreach($history as $entry)
            @php $video = $entry->video; @endphp
            @if($video)
            <div class="video-card">
                <a href="{{ route('videos.show', ['video' => $video->id, 'slug' => $video->slug, 't' => $entry->position]) }}" class="text-decoration-none text-white">
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $video->thumbnail) }}"
                             class="video-thumb rounded border border-light shadow-sm"
                             alt="{{ $video->title }}">

                        {{-- Duration --}}
                        @if($video->duration)
                            <div class="duration-overlay position-absolute bottom-0 end-0 m-1 px-2 py-1 text-white small rounded">
                                {{ $video->duration > 3600 ? gmdate('H:i:s', $video->duration) : gmdate('i:s', $video->duration) }}
                            </div>
                        @endif

                        {{-- Progress bar --}}
                        <div class="progress position-absolute bottom-0 start-0 w-100">
                            <div class="progress-bar bg-danger"
                                 role="progressbar"
                                 style="width: {{ ($video->duration > 0) ? round($entry->position / $video->duration * 100) : 0 }}%;">
                            </div>
                        </div>
                    </div>

                    <div class="mt-1 text-center small text-truncate" title="{{ $video->title }}">
                        {{ $video->title }}
                    </div>
                </a>
            </div>
            @endif
        @endforeach
    </div>
@endif

<h3 class="mb-4">Popular on Netflix</h3>
@include('partials.video-row', ['videos' => $popularVideos])

<h3 class="mt-5 mb-4">Trending Now</h3>
@include('partials.video-row', ['videos' => $trendingVideos])

<h3 class="mt-5 mb-4">TV Shows</h3>
@include('partials.video-row', ['videos' => $tvShows])

<h3 class="mt-5 mb-4">Blockbuster Action</h3>
@include('partials.video-row', ['videos' => $blockbusters])

<h3 class="mt-5 mb-4">Netflix Originals</h3>
@include('partials.video-row', ['videos' => $originals])

@endsection

@once
    @push('styles')
        <style>
            .video-grid {
                display: flex;
                flex-wrap: wrap;
                gap: 1rem;
                justify-content: flex-start;
            }

            .video-card {
                width: calc((100% - 5rem) / 6); /* 6 cards per row */
                min-width: 150px;
                transition: transform 0.3s ease;
            }

            .video-card:hover {
                transform: scale(1.05);
                z-index: 2;
            }

            .video-thumb {
                width: 100%;
                object-fit: cover;
                aspect-ratio: 16/9;
                transition: filter 0.3s ease;
            }

            .video-card:hover .video-thumb {
                filter: brightness(1.1);
            }

            .video-card:hover .duration-overlay {
                display: inline-block;
            }

            .duration-overlay {
                font-size: 0.75rem;
                background-color: rgba(0, 0, 0, 0.7);
                transition: all 0.3s ease;
                opacity: 0.8;
            }

            .progress {
                height: 4px;
                background-color: rgba(255, 255, 255, 0.1);
            }

            .progress-bar {
                transition: width 0.3s;
            }

            /* Responsive layout */
            @media (max-width: 1200px) {
                .video-card {
                    width: calc((100% - 3rem) / 4);
                }
            }

            @media (max-width: 992px) {
                .video-card {
                    width: calc((100% - 2rem) / 3);
                }
            }

            @media (max-width: 768px) {
                .video-card {
                    width: calc((100% - 1rem) / 2);
                }
            }

            @media (max-width: 480px) {
                .video-card {
                    width: 100%;
                }
            }
        </style>
    @endpush
@endonce
