<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Every page gets a CSRF token. Forms use @csrf to send it back. --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dwello') | Dwello</title>
    {{-- Browser tab icon (favicon). The SVG stays sharp; favicon.ico is a backup for old browsers. --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    {{-- 1. Bootstrap 5 from a CDN (the grid, buttons, forms, the phone slide-out menu) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- 2. Font Awesome icons. Use them like: <i class="fa-solid fa-house"></i> --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    {{-- 3. Google Fonts: Sora for headings, Manrope for normal text --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;800&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">
    {{-- 4. OUR OWN look. It comes LAST so it wins over Bootstrap. File: public/css/dwello.css --}}
    <link href="{{ asset('css/dwello.css') }}" rel="stylesheet">
</head>
<body class="dw-body">

{{-- =====================================================================
     GUESTS (not logged in): the top navigation bar, as before
     ===================================================================== --}}
@guest
<nav class="navbar navbar-expand-md dw-nav">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('images/logo-icon-light.svg') }}" class="dw-logo-img" alt=""> Dwello
        </a>
        <div class="ms-auto d-flex gap-2">
            <a href="{{ route('login') }}" class="btn btn-ghost-light btn-sm">
                <i class="fa-solid fa-right-to-bracket me-1"></i> Login
            </a>
            <a href="{{ route('register') }}" class="btn btn-sun btn-sm">
                <i class="fa-solid fa-user-plus me-1"></i> Register
            </a>
        </div>
    </div>
</nav>
@endguest

{{-- =====================================================================
     LOGGED-IN USERS: a sidebar on the left, the page on the right.
     .dw-shell puts the two side by side (see "SIDEBAR" in dwello.css).
     ===================================================================== --}}
@auth
<div class="dw-shell">

    {{-- Small top bar that only shows on phones/tablets (d-lg-none = hide on large screens).
         Its button opens the sidebar as a slide-out panel. --}}
    <div class="dw-mobilebar d-lg-none">
        <a class="dw-brand" href="{{ route('home') }}"><img src="{{ asset('images/logo-icon-light.svg') }}" class="dw-logo-img" alt=""> Dwello</a>
        <button class="btn btn-ghost-light btn-sm" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#dwSidebar" aria-controls="dwSidebar" aria-label="Open menu">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    {{-- THE SIDEBAR.
         "offcanvas-lg" (Bootstrap) = a normal sidebar on large screens,
         but a slide-out panel on smaller screens. --}}
    <aside class="dw-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="dwSidebar" aria-label="Main menu">
        <div class="dw-side-top">
            <a class="dw-brand" href="{{ route('home') }}"><img src="{{ asset('images/logo-icon-light.svg') }}" class="dw-logo-img" alt=""> Dwello</a>
            <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas"
                    data-bs-target="#dwSidebar" aria-label="Close menu"></button>
        </div>

        <p class="dw-side-label">Menu</p>
        <nav class="dw-side-nav">
            {{-- request()->routeIs(...) is true on the current page, so that link gets the "active" colour --}}
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i> Home
            </a>
            <a href="{{ route('properties.index') }}"
               class="{{ request()->routeIs('properties.index', 'properties.show') ? 'active' : '' }}">
                <i class="fa-solid fa-city"></i> All Listings
            </a>
            <a href="{{ route('properties.my') }}"
               class="{{ request()->routeIs('properties.my', 'properties.edit') ? 'active' : '' }}">
                <i class="fa-solid fa-folder-open"></i> My Listings
            </a>
            <a href="{{ route('properties.create') }}"
               class="{{ request()->routeIs('properties.create') ? 'active' : '' }}">
                <i class="fa-solid fa-circle-plus"></i> Add Listing
            </a>
        </nav>

        {{-- Bottom of the sidebar: who is logged in + Logout --}}
        <div class="dw-side-user">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="dw-avatar dw-avatar-lg">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <div class="text-truncate">
                    <div class="fw-bold text-white text-truncate">{{ auth()->user()->name }}</div>
                    <div class="small text-truncate">{{ auth()->user()->email }}</div>
                </div>
            </div>
            {{-- Logout must be a POST form (protected by CSRF), not a plain link --}}
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-ghost-light btn-sm w-100">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Everything on the right of the sidebar --}}
    <div class="dw-content">
@endauth

<div class="dw-page">

{{-- Full-width pages (the home page) use @section('fullwidth'). Normal pages use @section('content'). --}}
@hasSection('fullwidth')
    @yield('fullwidth')
@else
    {{-- Photo band with the page title. A page fills it with @section('heading').
         @section('banner', 'listings') picks the photo (names are in config/dwello.php).
         @section('banner_image') ... @endsection lets a page use any picture instead. --}}
    @hasSection('heading')
        @php
            $bannerPhoto = trim($__env->yieldContent('banner_image'))
                ?: $photo(trim($__env->yieldContent('banner', 'listings')));
        @endphp
        <header class="dw-photohead dw-pagehead" style="--dw-photo: {{ $bannerPhoto }};">
            <div class="container d-flex justify-content-between align-items-end flex-wrap gap-3">
                <div>
                    <h1>@yield('heading')</h1>
                    @hasSection('subheading') <p>@yield('subheading')</p> @endif
                </div>
                @yield('heading_button')
            </div>
        </header>
    @endif

    <main class="container pb-4 @hasSection('heading') dw-lift @else pt-4 @endif">
        {{-- Flash messages: in a controller use ->with('success', 'Listing created.') --}}
        @if (session('success'))
            <div class="alert alert-success"><i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation me-1"></i> {{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
@endif

</div>{{-- end .dw-page: everything above the footer --}}

{{-- The footer is pushed to the bottom of the screen even on short pages (see .dw-body in dwello.css) --}}
<footer class="dw-footer small">
    <div class="container d-flex justify-content-between flex-wrap gap-2">
        <span>&copy; {{ date('Y') }} Dwello &middot; Designed & Developed by K. H. S.
        Kavishka. </span>
        <span>Full Stack Engineering first year student @ Open University of Sri Lanka</span>
        @guest
            <span><a href="{{ route('login') }}">Login</a> &middot; <a href="{{ route('register') }}">Register</a></span>
        @endguest
    </div>
</footer>

@auth
    </div>{{-- end .dw-content --}}
</div>{{-- end .dw-shell --}}
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
