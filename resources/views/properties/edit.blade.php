@extends('layouts.app')

@section('title', 'Edit Listing')

{{-- Expects: $property (the listing being edited) --}}
{{-- These fill the photo title band in layouts/app.blade.php --}}
@section('banner', 'edit')
@section('heading', 'Edit Listing')
@section('subheading', 'Change any detail and save. Leave the image empty to keep the current one.')

@section('content')

<form action="{{ route('properties.update', $property) }}" method="POST" enctype="multipart/form-data"
      class="card p-4 p-lg-5" style="max-width: 760px;">
    @csrf
    @method('PUT')

    {{-- old('title', $property->title): show what the user just typed, otherwise the saved value --}}
    <div class="row g-3">
        <div class="col-12">
            <label for="title" class="form-label">Property title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $property->title) }}"
                   class="form-control @error('title') is-invalid @enderror">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label for="price" class="form-label">Price (LKR)</label>
            <input type="number" id="price" name="price" value="{{ old('price', $property->price) }}" min="0"
                   class="form-control @error('price') is-invalid @enderror">
            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label for="contact_number" class="form-label">Contact number</label>
            <input type="text" id="contact_number" name="contact_number"
                   value="{{ old('contact_number', $property->contact_number) }}"
                   class="form-control @error('contact_number') is-invalid @enderror">
            @error('contact_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label for="location" class="form-label">Location / address</label>
            <input type="text" id="location" name="location" value="{{ old('location', $property->location) }}"
                   class="form-control @error('location') is-invalid @enderror">
            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="5"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $property->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label for="property_image" class="form-label">Property image</label>
            <div class="d-flex align-items-center gap-3 mb-2">
                <img src="{{ asset('storage/' . $property->property_image) }}" class="thumb" alt="Current image">
                <span class="form-text m-0">Current image. Choose a new file to replace it.</span>
            </div>
            <input type="file" id="property_image" name="property_image" accept="image/*"
                   class="form-control @error('property_image') is-invalid @enderror">
            @error('property_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-brand btn-lg">Save changes</button>
        <a href="{{ route('properties.my') }}" class="btn btn-ghost">Cancel</a>
    </div>
</form>
@endsection
