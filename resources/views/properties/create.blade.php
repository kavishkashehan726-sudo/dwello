@extends('layouts.app')

@section('title', 'Add Listing')

{{-- These fill the photo title band in layouts/app.blade.php --}}
@section('banner', 'add')
@section('heading', 'Add a Listing')
@section('subheading', 'Fill in the details buyers need. All fields are required.')

@section('content')

{{-- enctype is REQUIRED or the image file will not be uploaded --}}
<form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data"
      class="card p-4 p-lg-5" style="max-width: 760px;">
    @csrf

    <div class="row g-3">
        <div class="col-12">
            <label for="title" class="form-label">Property title</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}"
                   class="form-control @error('title') is-invalid @enderror"
                   placeholder="e.g. 3-bedroom house in Nugegoda">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label for="price" class="form-label">Price (LKR)</label>
            <input type="number" id="price" name="price" value="{{ old('price') }}" min="0"
                   class="form-control @error('price') is-invalid @enderror">
            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label for="contact_number" class="form-label">Contact number</label>
            <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number') }}"
                   class="form-control @error('contact_number') is-invalid @enderror" placeholder="077 123 4567">
            @error('contact_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label for="location" class="form-label">Location / address</label>
            <input type="text" id="location" name="location" value="{{ old('location') }}"
                   class="form-control @error('location') is-invalid @enderror">
            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="5"
                      class="form-control @error('description') is-invalid @enderror"
                      placeholder="Bedrooms, bathrooms, land size, parking...">{{ old('description') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label for="property_image" class="form-label">Property image</label>
            <input type="file" id="property_image" name="property_image" accept="image/*"
                   class="form-control @error('property_image') is-invalid @enderror">
            <div class="form-text">JPG or PNG, up to 2 MB.</div>
            @error('property_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-brand btn-lg">Publish listing</button>
        <a href="{{ route('properties.my') }}" class="btn btn-ghost">Cancel</a>
    </div>
</form>
@endsection
