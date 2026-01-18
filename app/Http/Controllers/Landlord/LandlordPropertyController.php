<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\Amenity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LandlordPropertyController extends Controller
{
    

    public function index(Request $request)
    {
        $query = Property::where('user_id', Auth::id())
            ->with(['primaryImage', 'bookings']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $properties = $query->latest()->paginate(12);

        return view('landlord.properties.index', compact('properties'));
    }

    public function create()
    {
        $amenities = Amenity::all();
        $propertyTypes = ['apartment', 'house', 'condo', 'townhouse', 'studio', 'villa'];

        return view('landlord.properties.create', compact('amenities', 'propertyTypes'));
    }

    public function store(Request $request)
{
    try {
        // Log incoming data for debugging
        \Log::info('Property Store Attempt', [
            'user_id' => Auth::id(),
            'data' => $request->except('images'),
            'has_images' => $request->hasFile('images'),
        ]);

        // Validate
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:apartment,house,condo,townhouse,studio,villa',
            'price' => 'required|numeric|min:0',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'bedrooms' => 'required|integer|min:0|max:50',
            'bathrooms' => 'required|integer|min:0|max:50',
            'area' => 'required|integer|min:1|max:1000000',
            'floor' => 'nullable|integer|min:0|max:200',
            'year_built' => 'nullable|integer|min:1800|max:' . date('Y'),
            'amenities' => 'nullable|array',
            'amenities.*' => 'exists:amenities,id',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        // Prepare data for creation
        $propertyData = [
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'description' => $validated['description'],
            'type' => $validated['type'],
            'status' => 'available',
            'price' => $validated['price'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'country' => $validated['country'],
            'zip_code' => $validated['zip_code'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'bedrooms' => $validated['bedrooms'],
            'bathrooms' => $validated['bathrooms'],
            'area' => $validated['area'],
            'floor' => $validated['floor'] ?? null,
            'year_built' => $validated['year_built'] ?? null,
            'is_furnished' => $request->has('is_furnished') ? 1 : 0,
            'pets_allowed' => $request->has('pets_allowed') ? 1 : 0,
            'is_featured' => false,
            'views' => 0,
        ];

        // Create property
        $property = Property::create($propertyData);

        \Log::info('Property Created', ['property_id' => $property->id]);

        // Attach amenities if provided
        if ($request->has('amenities') && is_array($request->amenities)) {
            $property->amenities()->attach($request->amenities);
            \Log::info('Amenities Attached', ['count' => count($request->amenities)]);
        }

        // Handle image uploads
        if ($request->hasFile('images')) {
            $uploadedImages = 0;
            foreach ($request->file('images') as $index => $image) {
                try {
                    if ($image->isValid()) {
                        $path = $image->store('properties', 'public');
                        
                        PropertyImage::create([
                            'property_id' => $property->id,
                            'image_path' => $path,
                            'is_primary' => $index === 0,
                            'order' => $index + 1,
                        ]);
                        $uploadedImages++;
                    }
                } catch (\Exception $e) {
                    \Log::error('Image upload failed', [
                        'error' => $e->getMessage(),
                        'index' => $index
                    ]);
                }
            }
            \Log::info('Images Uploaded', ['count' => $uploadedImages]);
        }

        return redirect()
            ->route('landlord.properties.show', $property->id)
            ->with('success', 'Property created successfully!');

    } catch (\Illuminate\Validation\ValidationException $e) {
        \Log::error('Validation Failed', ['errors' => $e->errors()]);
        return redirect()
            ->back()
            ->withErrors($e->errors())
            ->withInput();
            
    } catch (\Exception $e) {
        \Log::error('Property Creation Failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return redirect()
            ->back()
            ->with('error', 'Failed to create property: ' . $e->getMessage())
            ->withInput();
    }
}

    public function show($id)
    {
        $property = Property::where('id', $id)
            ->where('user_id', Auth::id())
            ->with(['images', 'amenities', 'bookings.user', 'reviews.user'])
            ->firstOrFail();

        return view('landlord.properties.show', compact('property'));
    }

    public function edit($id)
    {
        $property = Property::where('id', $id)
            ->where('user_id', Auth::id())
            ->with(['images', 'amenities'])
            ->firstOrFail();

        $amenities = Amenity::all();
        $propertyTypes = ['apartment', 'house', 'condo', 'townhouse', 'studio', 'villa'];

        return view('landlord.properties.edit', compact('property', 'amenities', 'propertyTypes'));
    }

    public function update(Request $request, $id)
    {
        $property = Property::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:apartment,house,condo,townhouse,studio,villa',
            'slug'  => 'required',
            'status' => 'required|in:available,rented,maintenance',
            'price' => 'required|numeric|min:0',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'area' => 'required|integer|min:0',
            'floor' => 'nullable|integer',
            'year_built' => 'nullable|integer|min:1800|max:' . date('Y'),
            'is_furnished' => 'boolean',
            'pets_allowed' => 'boolean',
            'amenities' => 'nullable|array',
            'amenities.*' => 'exists:amenities,id',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_furnished'] = $request->has('is_furnished');
        $validated['pets_allowed'] = $request->has('pets_allowed');

        $property->update($validated);

        // Sync amenities
        if ($request->has('amenities')) {
            $property->amenities()->sync($request->amenities);
        } else {
            $property->amenities()->detach();
        }

        // Handle new image uploads
        if ($request->hasFile('images')) {
            $currentImagesCount = $property->images()->count();
            
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('properties', 'public');
                
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path,
                    'is_primary' => $currentImagesCount === 0 && $index === 0,
                    'order' => $currentImagesCount + $index + 1,
                ]);
            }
        }

        return redirect()->route('landlord.properties.show', $property->id)
            ->with('success', 'Property updated successfully!');
    }

    public function destroy($id)
    {
        $property = Property::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Delete all images from storage
        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $property->delete();

        return redirect()->route('landlord.properties.index')
            ->with('success', 'Property deleted successfully.');
    }

    public function deleteImage($propertyId, $imageId)
    {
        $property = Property::where('id', $propertyId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $image = PropertyImage::where('id', $imageId)
            ->where('property_id', $propertyId)
            ->firstOrFail();

        // Delete from storage
        Storage::disk('public')->delete($image->image_path);

        // If this was the primary image, set another image as primary
        if ($image->is_primary) {
            $nextImage = PropertyImage::where('property_id', $propertyId)
                ->where('id', '!=', $imageId)
                ->first();
            
            if ($nextImage) {
                $nextImage->update(['is_primary' => true]);
            }
        }

        $image->delete();

        return back()->with('success', 'Image deleted successfully.');
    }

    public function setPrimaryImage($propertyId, $imageId)
    {
        $property = Property::where('id', $propertyId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Remove primary from all images
        PropertyImage::where('property_id', $propertyId)
            ->update(['is_primary' => false]);

        // Set new primary image
        PropertyImage::where('id', $imageId)
            ->where('property_id', $propertyId)
            ->update(['is_primary' => true]);

        return back()->with('success', 'Primary image updated successfully.');
    }
}
