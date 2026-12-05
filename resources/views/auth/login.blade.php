@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center py-lg-4">
    <div class="col-lg-9">
        <div class="card dw-auth">
            <div class="row g-0">
                {{-- Left: blue picture side (hidden on phones by the CSS) --}}
                <div class="col-sm-5 dw-photohead dw-auth-photo" style="--dw-photo: {{ $photo('login') }};">
                    <div class="dw-auth-side">
                        <div class="dw-arch"><span></span></div>
                        <div>
                            <h2>Welcome back home.</h2>
                            <p class="mb-0 opacity-75">Your listings are waiting behind this door.</p>
                        </div>
                    </div>
                </div>

                {{-- Right: the form (field names unchanged) --}}
                <div class="col-sm-7 p-4 p-lg-5">
                    {{-- A way out for visitors who change their mind --}}
                    <a href="{{ route('home') }}" class="dw-back"><i class="fa-solid fa-arrow-left"></i> Back to home</a>
                    <h1 class="h3">Log in</h1>
                    <p class="text-muted">Post and manage your property ads.</p>

                    {{-- Shows "These credentials do not match our records." when login fails --}}
                    @error('email')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <button type="submit" class="btn btn-brand btn-lg w-100">Log in</button>
                    </form>

                    <p class="text-center text-muted small mt-3 mb-0">
                        New here? <a href="{{ route('register') }}">Create an account</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
