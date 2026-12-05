<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    // All listings, newest first. with('user') also loads each owner's name.
    public function index()
    {
        $properties = Property::with('user')->latest()->get();
        return view('properties.index', compact('properties'));
    }

    // Only the logged-in user's listings
    public function myListings()
    {
        $properties = auth()->user()->properties()->latest()->get();
        return view('properties.my', compact('properties'));
    }

    // One listing with ALL its details (full description). Any logged-in user can view it.
    public function show(Property $property)
    {
        $property->load('user'); // also get the owner's name
        return view('properties.show', compact('property'));
    }

    // Show the empty "Add Listing" form
    public function create()
    {
        return view('properties.create');
    }

    // Save a new listing
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'price'          => 'required|numeric|min:0',
            'contact_number' => 'required|string|max:20',
            'location'       => 'required|string|max:255',
            'description'    => 'required|string',
            'property_image' => 'required|image|mimes:jpg,jpeg,png|max:2048', // only images, 2MB max
        ]);

        // Save the photo and keep its path, e.g. "properties/abc123.jpg"
        $data['property_image'] = $request->file('property_image')->store('properties', 'public');

        // Creating through the relationship sets user_id to the logged-in user automatically
        auth()->user()->properties()->create($data);

        return redirect()->route('properties.my')->with('success', 'Listing created.');
    }

    // Show the edit form (owners only)
    public function edit(Property $property)
    {
        Gate::authorize('update', $property); // anyone else gets "403 Forbidden"
        return view('properties.edit', compact('property'));
    }

    // Save the changes (owners only)
    public function update(Request $request, Property $property)
    {
        Gate::authorize('update', $property);

        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'price'          => 'required|numeric|min:0',
            'contact_number' => 'required|string|max:20',
            'location'       => 'required|string|max:255',
            'description'    => 'required|string',
            'property_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // optional when editing
        ]);

        // Only replace the photo if a new one was chosen
        if ($request->hasFile('property_image')) {
            Storage::disk('public')->delete($property->property_image); // remove old file
            $data['property_image'] = $request->file('property_image')->store('properties', 'public');
        }

        $property->update($data);
        return redirect()->route('properties.my')->with('success', 'Listing updated.');
    }

    // Delete a listing (owners only)
    public function destroy(Property $property)
    {
        Gate::authorize('delete', $property);
        Storage::disk('public')->delete($property->property_image);
        $property->delete();
        return redirect()->route('properties.my')->with('success', 'Listing deleted.');
    }
}