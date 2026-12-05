@extends('layouts.app')

@section('title', 'All Listings')

{{-- These fill the photo title band in layouts/app.blade.php --}}
@section('banner', 'listings')
@section('heading', 'All Listings')
@section('subheading')
    {{ $properties->count() }} properties posted by our members
@endsection

{{-- Expects: $properties (every listing, with ->user loaded) --}}
@section('content')
@if ($properties->isEmpty())
    <div class="card p-5 text-center text-muted">No listings yet. Be the first to add one!</div>
@else
    <div class="row g-4">
        @foreach ($properties as $property)
            <div class="col-md-6 col-lg-4">
                <div class="card dw-card h-100">
                    {{-- Images are saved in storage/app/public. Run: php artisan storage:link --}}
                    <div class="dw-photo">
                        <img src="{{ asset('storage/' . $property->property_image) }}" alt="{{ $property->title }}">
                        <span class="dw-price">Rs. {{ number_format($property->price) }}</span>
                    </div>

                    <div class="card-body">
                        {{-- {{ }} escapes HTML automatically, which prevents XSS --}}
                        <h2 class="h5 fw-bold mb-2"><a href="{{ route('properties.show', $property) }}">{{ $property->title }}</a></h2>
                        <div class="dw-meta"><i class="fa-solid fa-location-dot"></i> {{ $property->location }}</div>
                        <div class="dw-meta"><i class="fa-solid fa-phone"></i> {{ $property->contact_number }}</div>
                        <p class="text-muted small mt-2 mb-1">{{ Str::limit($property->description, 100) }}</p>
                        {{-- The card only has room for a short preview. The full text is on the details page. --}}
                        <a href="{{ route('properties.show', $property) }}" class="dw-readmore small">Read more &rarr;</a>
                    </div>

                    <div class="card-footer d-flex justify-content-between align-items-center small text-muted">
                        <span class="d-flex align-items-center gap-2">
                            <span class="dw-avatar">{{ strtoupper(substr($property->user->name, 0, 1)) }}</span>
                            <strong class="text-body">{{ $property->user->name }}</strong>
                        </span>

                        {{-- Edit/Delete only show for the owner (needs a PropertyPolicy) --}}
                        @can('update', $property)
                            <span class="d-flex gap-2">
                                <a href="{{ route('properties.edit', $property) }}" class="btn btn-ghost btn-sm">Edit</a>
                                <form action="{{ route('properties.destroy', $property) }}" method="POST"
                                      onsubmit="return confirm('Delete this listing? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
                            </span>
                        @else
                            <span>{{ $property->created_at->format('d M Y') }}</span>
                        @endcan
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
