@extends('layouts.app')

@section('title', 'Find or list property in Sri Lanka')

{{--
    Public landing page. Anyone can see it, logged in or not.
    It shows NO real listings: those are only for logged-in users.
    Photos come from public/images/ (run download-images.bat once).
    If a file is missing, onerror="..." swaps in the same photo from Unsplash.
--}}
@section('fullwidth')

{{-- HERO: house photo background, text left, arched "doorway" photos right --}}
<section class="dw-photohead dw-hero" style="--dw-photo: {{ $photo('hero-bg') }};">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h1 class="mb-3">Your next home is <span class="dw-mark">one door</span> away.</h1>
                <p class="lead mb-4">
                    Dwello is a simple place to post houses, apartments, land and annexes for sale or rent
                    in Sri Lanka. Create a free account, add a photo and a price, and manage every ad from one page.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    @auth
                        <a href="{{ route('properties.index') }}" class="btn btn-sun btn-lg">Browse listings</a>
                        <a href="{{ route('properties.create') }}" class="btn btn-ghost-light btn-lg">Post a property</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-sun btn-lg">Create free account</a>
                        <a href="{{ route('login') }}" class="btn btn-ghost-light btn-lg">I have an account</a>
                    @endauth
                </div>
                <div class="dw-stats">
                    <div><strong>Free</strong><span>to post listings</span></div>
                    <div><strong>5 min</strong><span>to publish an ad</span></div>
                    <div><strong>Owner only</strong><span>can edit or delete</span></div>
                </div>
            </div>

            {{-- Decorative photos (hidden on small phones) --}}
            <div class="col-lg-6 d-none d-sm-block">
                <div class="dw-doorway" aria-hidden="true">
                    <img src="{{ asset('images/hero-1.jpg') }}" class="big" alt=""
                         onerror="this.onerror=null; this.src='{{ config('dwello.photos.hero-1') }}'">
                    <img src="{{ asset('images/hero-2.jpg') }}" class="small s1" alt=""
                         onerror="this.onerror=null; this.src='{{ config('dwello.photos.hero-2') }}'">
                    <img src="{{ asset('images/hero-3.jpg') }}" class="small s2" alt=""
                         onerror="this.onerror=null; this.src='{{ config('dwello.photos.hero-3') }}'">
                    <span class="dw-price tag">Rs. 28,500,000</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- HOW IT WORKS --}}
<section class="dw-section">
    <div class="container">
        <h2 class="mb-4">From sign-up to published ad in three steps</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="dw-step">
                    <div class="n">1</div>
                    <h3 class="h5 fw-bold">Create your account</h3>
                    <p class="text-muted mb-0">Register with your name and email. Your password is stored securely and never shown to anyone.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dw-step">
                    <div class="n">2</div>
                    <h3 class="h5 fw-bold">Post your property</h3>
                    <p class="text-muted mb-0">Add a title, photo, description, location, price and a contact number buyers can call.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dw-step">
                    <div class="n">3</div>
                    <h3 class="h5 fw-bold">Manage your ads</h3>
                    <p class="text-muted mb-0">Edit the price, change the photo or remove the ad from My Listings once it is sold.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FEATURES: plain text blocks with a yellow line on the left --}}
<section class="dw-section bg-white border-top border-bottom">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-4">
                <h2>Built for people selling their own property</h2>
                <p class="text-muted">No agents, no hidden fees. Just you, your photos and the buyer.</p>
            </div>
            <div class="col-lg-8">
                <div class="row g-4">
                    @php
                        // A simple PHP array keeps the HTML short.
                        $features = [
                            ['Photo ads', 'Every listing has a cover photo so buyers see the place first.'],
                            ['Only you can edit', 'Your ads can only be changed or deleted from your own account.'],
                            ['Direct contact', 'Buyers call you on the number you give. No middleman.'],
                            ['Secure accounts', 'Hashed passwords, protected forms and members-only pages.'],
                        ];
                    @endphp
                    @foreach ($features as [$title, $text])
                        <div class="col-sm-6">
                            <div class="dw-feature">
                                <h3 class="h6 fw-bold mb-1">{{ $title }}</h3>
                                <p class="text-muted small mb-0">{{ $text }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- PROPERTY TYPES --}}
<section class="dw-section">
    <div class="container">
        <h2 class="mb-4">Any kind of property</h2>
        <div class="d-flex flex-wrap gap-2">
            @foreach (['Houses', 'Apartments', 'Bare land', 'Annexes & rooms', 'Bungalows', 'Shops & offices'] as $type)
                <span class="dw-chip">{{ $type }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- CALL TO ACTION --}}
@guest
<section class="pb-2">
    <div class="container">
        <div class="dw-photohead dw-cta d-flex flex-wrap justify-content-between align-items-center gap-3"
             style="--dw-photo: {{ $photo('listings') }};">
            <div>
                <h2 class="h3 mb-1">Ready to post your first ad?</h2>
                <p class="mb-0 opacity-75">Join Dwello today. It takes less than a minute.</p>
            </div>
            <a href="{{ route('register') }}" class="btn btn-sun btn-lg">Get started</a>
        </div>
    </div>
</section>
@endguest

@endsection
