@extends('layouts.dashboard')

@section('title', $property->title)
@section('page-title', 'Property Details')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.properties.index') }}" class="text-indigo-600 hover:text-indigo-700">
        ← Back to Properties
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Images -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            @if($property->images->count() > 0)
                <div class="relative">
                    <img src="{{ asset('storage/' . $property->images->first()->image_path) }}" alt="{{ $property->title }}" class="w-full h-96 object-cover">
                </div>
                @if($property->images->count() > 1)
                    <div class="grid grid-cols-4 gap-2 p-4">
                        @foreach($property->images->take(4) as $image)
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $property->title }}" class="w-full h-24 object-cover rounded">
                        @endforeach
                    </div>
                @endif
            @endif
        </div>

        <!-- Details -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ $property->title }}</h2>
            
            <div class="grid grid-cols-4 gap-4 mb-6 pb-6 border-b">
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900">{{ $property->bedrooms }}</div>
                    <div class="text-sm text-gray-600">Bedrooms</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900">{{ $property->bathrooms }}</div>
                    <div class="text-sm text-gray-600">Bathrooms</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900">{{ number_format($property->area) }}</div>
                    <div class="text-sm text-gray-600">Sq Ft</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900">${{ number_format($property->price) }}</div>
                    <div class="text-sm text-gray-600">Per Month</div>
                </div>
            </div>

            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Description</h3>
                <p class="text-gray-700">{{ $property->description }}</p>
            </div>

            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Location</h3>
                <p class="text-gray-700">{{ $property->address }}</p>
                <p class="text-gray-700">{{ $property->city }}, {{ $property->state }} {{ $property->zip_code }}</p>
                <p class="text-gray-700">{{ $property->country }}</p>
            </div>

            @if($property->amenities->count() > 0)
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Amenities</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                        @foreach($property->amenities as $amenity)
                            <div class="flex items-center bg-gray-50 px-3 py-2 rounded">
                                <svg class="w-4 h-4 text-indigo-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-sm text-gray-700">{{ $amenity->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Bookings -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Bookings for this Property</h3>
            @if($property->bookings->count() > 0)
                <div class="space-y-3">
                    @foreach($property->bookings as $booking)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $booking->user->name }}</h4>
                                    <p class="text-sm text-gray-600">{{ $booking->user->email }}</p>
                                    <p class="text-sm text-gray-500 mt-1">Start: {{ $booking->start_date->format('M d, Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        @if($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($booking->status === 'approved') bg-blue-100 text-blue-800
                                        @elseif($booking->status === 'active') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}" class="block mt-2 text-indigo-600 hover:text-indigo-700 text-sm">
                                        View Details →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">No bookings yet for this property.</p>
            @endif
        </div>
    </div>

    <!-- Sidebar -->
    <div class="lg:col-span-1">
        <!-- Property Info -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Property Information</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Type:</span>
                    <span class="font-semibold text-gray-900">{{ ucfirst($property->type) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Status:</span>
                    <span class="font-semibold {{ $property->status === 'available' ? 'text-green-600' : 'text-red-600' }}">
                        {{ ucfirst($property->status) }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Featured:</span>
                    <span class="font-semibold text-gray-900">{{ $property->is_featured ? 'Yes' : 'No' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Furnished:</span>
                    <span class="font-semibold text-gray-900">{{ $property->is_furnished ? 'Yes' : 'No' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Pets Allowed:</span>
                    <span class="font-semibold text-gray-900">{{ $property->pets_allowed ? 'Yes' : 'No' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Views:</span>
                    <span class="font-semibold text-gray-900">{{ $property->views }}</span>
                </div>
                @if($property->year_built)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Year Built:</span>
                        <span class="font-semibold text-gray-900">{{ $property->year_built }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Owner Info -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Property Owner</h3>
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-lg">
                    {{ substr($property->owner->name, 0, 1) }}
                </div>
                <div class="ml-3">
                    <h4 class="font-semibold text-gray-900">{{ $property->owner->name }}</h4>
                    <p class="text-sm text-gray-600">{{ $property->owner->email }}</p>
                </div>
            </div>
            @if($property->owner->phone)
                <p class="text-sm text-gray-600">Phone: {{ $property->owner->phone }}</p>
            @endif
            <a href="{{ route('admin.users.show', $property->owner->id) }}" class="block mt-4 text-center bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200">
                View Owner Profile
            </a>
        </div>

        <!-- Actions -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
            <div class="space-y-2">
                <a href="{{ route('properties.show', $property->slug) }}" target="_blank" class="block w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-center">
                    View on Website
                </a>
                <form action="{{ route('admin.properties.toggle-featured', $property->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="w-full bg-yellow-100 text-yellow-800 px-4 py-2 rounded-md hover:bg-yellow-200">
                        {{ $property->is_featured ? 'Remove from Featured' : 'Mark as Featured' }}
                    </button>
                </form>
                <form action="{{ route('admin.properties.destroy', $property->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this property?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                        Delete Property
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection