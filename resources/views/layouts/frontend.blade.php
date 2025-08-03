<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'FlixClone')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom Styles -->
    <style>
        body {
            background-color: #141414;
            color: #fff;
        }
        .video-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
        }
        .video-card {
            transition: transform 0.3s;
        }
        .video-card:hover {
            transform: scale(1.05);
        }
        .navbar {
            background-color: #000;
        }
    </style>

      {{-- SEO Meta --}}
    @yield('meta')

    {{-- Styles --}}
  
    @stack('styles')
</head>

<body class="{{ auth()->check() && (auth()->user()->preferences['dark_mode'] ?? false) ? 'bg-dark text-light' : '' }}">

<!-- Header/Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand" href="/">
        <img src="https://github.com/carlosavilae/Netflix-Clone/blob/master/img/logo.PNG?raw=true" height="30">
    </a>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('watchlist.index') }}">Watch List</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('browse.index') }}">Browse</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('profile.index') }}">Profile</a></li>
        </ul>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-search"></i></a></li>

            @auth
            <!-- Notifications -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="notificationsDropdown" role="button" data-bs-toggle="dropdown">
                    🔔 Notifications 
                    @if (auth()->user()->unreadNotifications->count())
                        <span class="badge bg-danger">{{ auth()->user()->unreadNotifications->count() }}</span>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown">
    @forelse (auth()->user()->unreadNotifications->take(5) as $notification)
        @php
            $video = \App\Models\Video::find($notification->data['video_id']);
        @endphp
        @if ($video)
            <li>
                <a class="dropdown-item" href="{{ route('videos.show', ['video' => $video->id, 'slug' => $video->slug]) }}">
                    {{ $notification->data['message'] }}
                </a>
            </li>
        @else
            <li>
                <span class="dropdown-item text-muted">Video not found</span>
            </li>
        @endif
    @empty
        <li><span class="dropdown-item text-muted">No new notifications</span></li>
    @endforelse
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item text-center" href="{{ route('notifications.index') }}">View all</a></li>
</ul>
            </li>

            <!-- User Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                    {{ auth()->user()->name }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end bg-dark">
                    <li><a class="dropdown-item text-white" href="{{ route('profile.edit') }}">Profile</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item text-white" type="submit">Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
            @else
            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
            @endauth
        </ul>
    </div>
</nav>

<!-- Main Content -->
<div class="container my-4">
    @yield('content')
</div>

<!-- Footer -->
<footer class="bg-black text-light py-4 text-center mt-5">
    <div class="mb-2">
        <a href="#" class="text-light mx-2"><i class="fab fa-facebook-square fa-lg"></i></a>
        <a href="#" class="text-light mx-2"><i class="fab fa-instagram fa-lg"></i></a>
        <a href="#" class="text-light mx-2"><i class="fab fa-twitter fa-lg"></i></a>
        <a href="#" class="text-light mx-2"><i class="fab fa-youtube fa-lg"></i></a>
    </div>
    <p class="mb-0">© 2025 FlixClone</p>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>
