@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="row justify-content-center py-lg-4">
    <div class="col-lg-9">
        <div class="card dw-auth">
            <div class="row g-0">
                {{-- Left: blue picture side (hidden on phones by the CSS) --}}
                <div class="col-sm-5 dw-photohead dw-auth-photo" style="--dw-photo: {{ $photo('register') }};">
                    <div class="dw-auth-side">
                        <div class="dw-arch"><span></span></div>
                        <div>
                            <h2>Open your door to buyers.</h2>
                            <p class="mb-0 opacity-75">Free to join. Post as many listings as you like.</p>
                        </div>
                    </div>
                </div>

                {{-- Right: the form (field names unchanged) --}}
                <div class="col-sm-7 p-4 p-lg-5">
                    {{-- A way out for visitors who change their mind --}}
                    <a href="{{ route('home') }}" class="dw-back"><i class="fa-solid fa-arrow-left"></i> Back to home</a>
                    <h1 class="h3">Create your account</h1>
                    <p class="text-muted">It takes less than a minute.</p>

                    <form action="{{ route('register') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Full name</label>
                            {{-- old('name') refills the box if validation fails --}}
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" id="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror" required>
                                <div class="form-text">At least 8 characters.</div>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                {{-- The name MUST be password_confirmation for Laravel's "confirmed" rule --}}
                                <label for="password_confirmation" class="form-label">Confirm password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                       class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-brand btn-lg w-100">Register</button>
                    </form>

                    <p class="text-center text-muted small mt-3 mb-0">
                        Already have an account? <a href="{{ route('login') }}">Log in</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
