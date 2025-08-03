<div class="video-grid">
    @foreach($videos as $video)
        <div class="video-card position-relative">
            <a href="{{ route('videos.show', ['video' => $video->id, 'slug' => $video->slug]) }}" class="text-decoration-none text-white">
                <div class="position-relative">
                    <img src="{{ asset('storage/' . $video->thumbnail) }}"
                         class="img-fluid rounded border border-light shadow-sm video-thumb"
                         alt="{{ $video->title }}">

                    @if($video->label)
                        <span class="badge bg-danger position-absolute top-0 start-0 m-1 text-uppercase small">
                            {{ $video->label }}
                        </span>
                    @endif

                    <div class="duration-overlay position-absolute bottom-0 end-0 m-1 px-2 py-1 bg-dark text-white small rounded d-none">
                        {{ $video->duration > 3600 ? gmdate('H:i:s', $video->duration) : gmdate('i:s', $video->duration ?? 0) }}
                    </div>
                </div>

                <div class="mt-1 text-center small text-truncate" title="{{ $video->title }}">
                    {{ $video->title }}
                </div>
            </a>
        </div>
    @endforeach
</div>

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
                width: calc((100% - 5rem) / 6); /* 6 items with 1rem gap in between */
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

            /* Responsive layout: 6 → 4 → 3 → 2 → 1 cards */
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
