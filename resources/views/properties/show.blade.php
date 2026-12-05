@extends('layouts.app')

@section('title', $property->title)

{{-- Expects: $property (one listing, with ->user loaded) --}}
{{-- The title band uses THIS listing's own photo as its background --}}
@section('banner_image')
    url('{{ asset('storage/' . $property->property_image) }}')
@endsection
@section('heading', $property->title)
@section('subheading', $property->location)

@section('content')
<div class="card p-4 p-lg-5">
    <div class="row g-5">
        {{-- Left: big arched photo --}}
        <div class="col-lg-6">
            <img src="{{ asset('storage/' . $property->property_image) }}" class="dw-detail-photo" alt="{{ $property->title }}">
        </div>

        {{-- Right: all the details --}}
        <div class="col-lg-6">
            <span class="dw-price fs-4">Rs. {{ number_format($property->price) }}</span>

            <dl class="dw-info mt-4 mb-0">
                <dt>Location</dt>
                <dd>{{ $property->location }}</dd>

                <dt>Contact number</dt>
                <dd><a href="tel:{{ $property->contact_number }}">{{ $property->contact_number }}</a></dd>

                <dt>Posted by</dt>
                <dd class="d-flex align-items-center gap-2">
                    <span class="dw-avatar">{{ strtoupper(substr($property->user->name, 0, 1)) }}</span>
                    {{ $property->user->name }}
                </dd>

                <dt>Listed on</dt>
                <dd>{{ $property->created_at->format('d M Y') }}</dd>
            </dl>

            {{-- Only the owner sees these buttons (PropertyPolicy) --}}
            @can('update', $property)
                <div class="d-flex gap-2">
                    <a href="{{ route('properties.edit', $property) }}" class="btn btn-ghost">Edit</a>
                    <form action="{{ route('properties.destroy', $property) }}" method="POST"
                          onsubmit="return confirm('Delete this listing? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">Delete</button>
                    </form>
                </div>
            @endcan
        </div>
    </div>

    <hr class="my-5">

    <h2 class="h4 mb-3">Description</h2>
    {{-- The FULL description. {{ }} still escapes it (XSS-safe);
         the CSS class keeps the owner's line breaks. --}}
    <p class="dw-description mb-0">{{ $property->description }}</p>
</div>

<a href="{{ route('properties.index') }}" class="btn btn-ghost mt-4">&larr; Back to all listings</a>
@endsection
