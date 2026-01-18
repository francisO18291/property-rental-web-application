@extends('layouts.dashboard')

@section('title', $property->title)
@section('page-title', 'Property Details')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <a href="{{ route('landlord.properties.index') }}" class="text-indigo-600 hover:text-indigo-700">
        ← Back to Properties
    </a>
    <div class="flex space-x-2">
        <a href="{{ route('properties.show', $property->slug) }}" target="_blank" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 font-semibold">
            View on Website
        </a>
        <a href="{{ route('landlord.properties.edit', $property->id) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 font-semibold">
            Edit Property
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Images -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            @if($property->images->count() > 0)
                <div class="relative">
                    <img src="{{ asset('storage/' . $property->images->first()->image_path) }}" alt="{{ $property->title }}" class="w-full h-96 object-cover" id="mainImage">
                </div>
                @if($property->images->count() > 1)
                    <div class="grid grid-cols-4 gap-2 p-4">
                        @foreach($property->images->take(4) as $image)
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $property->title }}" class="w-full h-24 object-cover rounded cursor-pointer hover:opacity-75" onclick="document.getElementById('mainImage').src='{{ asset('storage/' . $image->image_path) }}'">
                        @endforeach
                    </div>
                @endif
            @else
                <div class="w-full h-96 bg-gray-300 flex items-center justify-center">
                    <span class="text-gray-500 text-lg">No Images Available</span>
                </div>
            @endif
        </div>

        <!-- Details -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $property->title }}</h2>
                    <div class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        {{ $property->address }}, {{ $property->city }}, {{ $property->state }}
                    </div>
                </div>
                <span class="px-3 py-1 text-sm font-semibold rounded-full
                    @if($property->status === 'available') bg-green-100 text-green-800
                    @elseif($property->status === 'rented') bg-red-100 text-red-800
                    @else bg-yellow-100 text-yellow-800
                    @endif">
                    {{ ucfirst($property->status) }}
                </span>
            </div>
            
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
                    <div class="text-2xl font-bold text-gray-900">{{ $property->views }}</div>
                    <div class="text-sm text-gray-600">Views</div>
                </div>
            </div>

            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Description</h3>
                <p class="text-gray-700">{{ $property->description }}</p>
            </div>

            @if($property->amenities->count() > 0)
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Amenities</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($property->amenities as $amenity)
                            <div class="flex items-center bg-gray-50 px-3 py-2 rounded">
                                <svg class="w-5 h-5 text-indigo-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Bookings for this Property</h3>
                @if($property->bookings->where('status', 'pending')->count() > 0)
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-sm font-semibold rounded-full">
                        {{ $property->bookings->where('status', 'pending')->count() }} Pending
                    </span>
                @endif
            </div>
            @if($property->bookings->count() > 0)
                <div class="space-y-3">
                    @foreach($property->bookings as $booking)
                        <div class="border border-gray-200 rounded-lg p-4 hover:border-indigo-300 transition">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $booking->user->name }}</h4>
                                    <p class="text-sm text-gray-600">{{ $booking->user->email }}</p>
                                    <p class="text-sm text-gray-500 mt-1">Start: {{ $booking->start_date->format('M d, Y') }}</p>
                                    <p class="text-sm text-gray-500">Amount: ${{ number_format($booking->total_amount) }}</p>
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
                                    <a href="{{ route('landlord.bookings.show', $booking->id) }}" class="block mt-2 text-indigo-600 hover:text-indigo-700 text-sm">
                                        View Details →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No bookings yet for this property.</p>
            @endif
        </div>

        <!-- Reviews -->
        @if($property->reviews->count() > 0)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Reviews ({{ $property->reviews->count() }})</h3>
                <div class="mb-4">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-gray-900 mr-3">{{ number_format($property->averageRating(), 1) }}</div>
                        <div>
                            <div class="flex items-center">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-5 h-5 {{ $i <= $property->averageRating() ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                @endfor
                            </div>
                            <p class="text-sm text-gray-600">Based on {{ $property->reviews->count() }} reviews</p>
                        </div>
                    </div>
                </div>
                <div class="space-y-4">
                    @foreach($property->reviews->take(5) as $review)
                        <div class="border-b border-gray-200 pb-4 last:border-b-0">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $review->user->name }}</h4>
                                    <div class="flex items-center mt-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                                <span class="text-sm text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-gray-700">{{ $review->comment }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Property Info -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Property Information</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Type:</span>
                    <span class="font-semibold text-gray-900">{{ ucfirst($property->type) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Monthly Rent:</span>
                    <span class="font-semibold text-indigo-600">${{ number_format($property->price) }}</span>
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
                <div class="flex justify-between">
                    <span class="text-gray-600">Listed:</span>
                    <span class="font-semibold text-gray-900">{{ $property->created_at->format('M d, Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Stats</h3>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm text-gray-600">Total Bookings</span>
                        <span class="font-bold text-gray-900">{{ $property->bookings->count() }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $property->bookings->count() > 0 ? min(100, $property->bookings->count() * 10) : 0 }}%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm text-gray-600">Pending Requests</span>
                        <span class="font-bold text-yellow-600">{{ $property->bookings->where('status', 'pending')->count() }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-yellow-500 h-2 rounded-full" style="width: {{ $property->bookings->where('status', 'pending')->count() > 0 ? min(100, $property->bookings->where('status', 'pending')->count() * 20) : 0 }}%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm text-gray-600">Reviews</span>
                        <span class="font-bold text-gray-900">{{ $property->reviews->count() }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-600 h-2 rounded-full" style="width: {{ $property->reviews->count() > 0 ? min(100, $property->reviews->count() * 10) : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
            <div class="space-y-2">
                <a href="{{ route('landlord.properties.edit', $property->id) }}" class="block w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-center font-semibold">
                    Edit Property
                </a>
                <a href="{{ route('properties.show', $property->slug) }}" target="_blank" class="block w-full bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 text-center font-semibold">
                    View on Website
                </a>
                <form action="{{ route('landlord.properties.destroy', $property->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this property? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 font-semibold">
                        Delete Property
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection