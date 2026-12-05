@extends('layouts.app')

@section('title', 'My Listings')

{{-- These fill the photo title band in layouts/app.blade.php --}}
@section('banner', 'my')
@section('heading', 'My Listings')
@section('subheading', 'Only you can edit or delete these.')
@section('heading_button')
    <a href="{{ route('properties.create') }}" class="btn btn-sun">+ Add Listing</a>
@endsection

{{-- Expects: $properties (only the logged-in user's listings) --}}
@section('content')
@if ($properties->isEmpty())
    <div class="card p-5 text-center text-muted">
        You have not posted any listings yet.
        <div class="mt-3"><a href="{{ route('properties.create') }}" class="btn btn-brand">Add your first listing</a></div>
    </div>
@else
    <div class="card overflow-hidden">
        <div class="table-responsive">
            <table class="table dw-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Photo</th><th>Title</th><th>Location</th><th class="text-end">Price (LKR)</th><th>Listed</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($properties as $property)
                    <tr>
                        <td><img src="{{ asset('storage/' . $property->property_image) }}" class="thumb" alt=""></td>
                        <td class="fw-bold"><a href="{{ route('properties.show', $property) }}" class="text-body">{{ $property->title }}</a></td>
                        <td>{{ $property->location }}</td>
                        <td class="text-end text-nowrap fw-bold">{{ number_format($property->price) }}</td>
                        <td class="text-nowrap">{{ $property->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('properties.show', $property) }}" class="btn btn-brand btn-sm">View</a>
                                <a href="{{ route('properties.edit', $property) }}" class="btn btn-ghost btn-sm">Edit</a>
                                {{-- HTML forms can't send DELETE, so @method('DELETE') fakes it --}}
                                <form action="{{ route('properties.destroy', $property) }}" method="POST"
                                      onsubmit="return confirm('Delete this listing? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
