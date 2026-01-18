@extends('layouts.dashboard')

@section('title', 'My Properties')
@section('page-title', 'My Properties')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <div class="flex-1 max-w-md">
            <form action="{{ route('landlord.properties.index') }}" method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search properties..." class="flex-1 px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <select name="status" class="px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500" style="padding-right: 30px">
                    <option value="">All Status</option>
                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="rented" {{ request('status') == 'rented' ? 'selected' : '' }}>Rented</option>
                    <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700">
                    Filter
                </button>
            </form>
        </div>
        <a href="{{ route('landlord.properties.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 font-semibold">
            + Add Property
        </a>
    </div>
</div>

@if($properties->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($properties as $property)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                <div class="relative h-48">
                    @if($property->primaryImage)
                        <img src="{{ asset('storage/' . $property->primaryImage->image_path) }}" alt="{{ $property->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                            <span class="text-gray-500">No Image</span>
                        </div>
                    @endif
                    <span class="absolute top-3 right-3 px-3 py-1 text-xs font-semibold rounded-full
                        @if($property->status === 'available') bg-green-500 text-white
                        @elseif($property->status === 'rented') bg-red-500 text-white
                        @else bg-yellow-500 text-white
                        @endif">
                        {{ ucfirst($property->status) }}
                    </span>
                </div>
                
                <div class="p-5">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $property->title }}</h3>
                    <p class="text-sm text-gray-600 mb-3">{{ $property->city }}, {{ $property->state }}</p>
                    
                    <div class="flex justify-between items-center text-sm text-gray-600 mb-4">
                        <span>{{ $property->bedrooms }} Beds</span>
                        <span>{{ $property->bathrooms }} Baths</span>
                        <span>{{ number_format($property->area) }} sqft</span>
                    </div>
                    
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-xl font-bold text-indigo-600">${{ number_format($property->price) }}<span class="text-sm text-gray-500">/mo</span></span>
                        <span class="text-sm text-gray-500">{{ $property->views }} views</span>
                    </div>

                    @if($property->bookings->count() > 0)
                        <div class="mb-4 text-sm">
                            <span class="text-gray-600">Bookings:</span>
                            <span class="font-semibold text-gray-900">{{ $property->bookings->count() }}</span>
                            @if($property->bookings->where('status', 'pending')->count() > 0)
                                <span class="ml-2 px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">
                                    {{ $property->bookings->where('status', 'pending')->count() }} Pending
                                </span>
                            @endif
                        </div>
                    @endif
                    
                    <div class="flex gap-2">
                        <a href="{{ route('landlord.properties.show', $property->id) }}" class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-center text-sm font-semibold">
                            View
                        </a>
                        <a href="{{ route('landlord.properties.edit', $property->id) }}" class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 text-center text-sm font-semibold">
                            Edit
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $properties->links() }}
    </div>
@else
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
        </svg>
        <h3 class="text-xl font-semibold text-gray-900 mb-2">No Properties Yet</h3>
        <p class="text-gray-600 mb-4">Start by adding your first property listing</p>
        <a href="{{ route('landlord.properties.create') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 font-semibold">
            Add Your First Property
        </a>
    </div>
@endif
@endsection