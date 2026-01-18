@extends('layouts.dashboard')

@section('title', 'Edit Property')
@section('page-title', 'Edit Property')

@section('content')
<div class="mb-4">
    <a href="{{ route('landlord.properties.show', $property->id) }}" class="text-indigo-600 hover:text-indigo-700">
        ← Back to Property
    </a>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <form action="{{ route('landlord.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Basic Information -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Property Title *</label>
                    <input type="text" name="title" value="{{ old('title', $property->title) }}" required class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('title') border-red-500 @enderror">
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                    <textarea name="description" rows="4" required class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('description') border-red-500 @enderror">{{ old('description', $property->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Property Type *</label>
                    <select name="type" required class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('type') border-red-500 @enderror">
                        @foreach($propertyTypes as $type)
                            <option value="{{ $type }}" {{ old('type', $property->type) == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                    @error('type')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Monthly Rent ($) *</label>
                    <input type="number" name="price" value="{{ old('price', $property->price) }}" step="0.01" min="0" required class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('price') border-red-500 @enderror">
                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                    <select name="status" required class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="available" {{ old('status', $property->status) == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="rented" {{ old('status', $property->status) == 'rented' ? 'selected' : '' }}>Rented</option>
                        <option value="maintenance" {{ old('status', $property->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Location -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Location</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Address *</label>
                    <input type="text" name="address" value="{{ old('address', $property->address) }}" required class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">City *</label>
                    <input type="text" name="city" value="{{ old('city', $property->city) }}" required class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">State *</label>
                    <input type="text" name="state" value="{{ old('state', $property->state) }}" required class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Zip Code *</label>
                    <input type="text" name="zip_code" value="{{ old('zip_code', $property->zip_code) }}" required class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Country *</label>
                    <input type="text" name="country" value="{{ old('country', $property->country) }}" required class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Latitude (Optional)</label>
                    <input type="number" name="latitude" value="{{ old('latitude', $property->latitude) }}" step="0.00000001" class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Longitude (Optional)</label>
                    <input type="number" name="longitude" value="{{ old('longitude', $property->longitude) }}" step="0.00000001" class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- Property Details -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Property Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bedrooms *</label>
                    <input type="number" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}" min="0" required class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bathrooms *</label>
                    <input type="number" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" min="0" required class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">

<div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Area (sqft) *</label>
                <input type="number" name="area" value="{{ old('area', $property->area) }}" min="0" required class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Floor (Optional)</label>
                <input type="number" name="floor" value="{{ old('floor', $property->floor) }}" class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Year Built (Optional)</label>
                <input type="number" name="year_built" value="{{ old('year_built', $property->year_built) }}" min="1800" max="{{ date('Y') }}" class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_furnished" value="1" {{ old('is_furnished', $property->is_furnished) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="ml-2 text-sm text-gray-700">Property is Furnished</span>
                </label>
            </div>

            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="pets_allowed" value="1" {{ old('pets_allowed', $property->pets_allowed) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="ml-2 text-sm text-gray-700">Pets Allowed</span>
                </label>
            </div>
        </div>
    </div>

    <!-- Amenities -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Amenities</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($amenities as $amenity)
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="amenities[]" value="{{ $amenity->id }}" 
                            {{ in_array($amenity->id, old('amenities', $property->amenities->pluck('id')->toArray())) ? 'checked' : '' }} 
                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">{{ $amenity->name }}</span>
                    </label>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Current Images -->
    @if($property->images->count() > 0)
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Current Images</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($property->images as $image)
                    <div class="relative">
                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="Property Image" class="w-full h-32 object-cover rounded">
                        @if($image->is_primary)
                            <span class="absolute top-2 left-2 bg-indigo-600 text-white px-2 py-1 rounded text-xs font-semibold">Primary</span>
                        @endif
                        <div class="absolute top-2 right-2 flex space-x-1">
                            @if(!$image->is_primary)
                                <form action="{{ route('landlord.properties.images.set-primary', [$property->id, $image->id]) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-blue-600 text-white p-1 rounded hover:bg-blue-700" title="Set as primary">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('landlord.properties.images.delete', [$property->id, $image->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this image?')">
                                @csrf
                             @method('DELETE')
                             <button type="submit" class="bg-red-600 text-white p-1 rounded hover:bg-red-700" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Add New Images -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Add New Images</h3>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Upload Images (Max 10)</label>
            <input type="file" name="images[]" multiple accept="image/*" class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <p class="text-sm text-gray-500 mt-1">New images will be added to existing images</p>
        </div>
    </div>

    <!-- Buttons -->
    <div class="flex justify-end space-x-4">
        <div>
        <a href="{{ route('landlord.properties.show', $property->id) }}" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-md hover:bg-gray-300 font-semibold">
            Cancel
        </a>
        </div>
        <div>
        <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 font-semibold">
            Update Property
        </button>
        </div>
    </div>
    
</form>

@endsection