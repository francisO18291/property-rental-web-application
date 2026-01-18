@extends('layouts.app')

@section('title', 'Properties')

@section('content')
<div class="bg-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Available Properties</h1>
            <p class="text-gray-600">Browse through {{ $properties->total() }} properties</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Filters Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Filters</h2>
                    
                    <form action="{{ route('properties.index') }}" method="GET">
                        <!-- Search -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search properties..." class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>

                        <!-- Property Type -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Property Type</label>
                            <select name="type" class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">All Types</option>
                                @foreach($propertyTypes as $type)
                                    <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                                        {{ ucfirst($type) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- City -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
                            <select name="city" class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">All Cities</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                                        {{ $city }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Price Range -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Price Range</label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                        </div>

                        <!-- Bedrooms -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bedrooms</label>
                            <select name="bedrooms" class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">Any</option>
                                <option value="1" {{ request('bedrooms') == '1' ? 'selected' : '' }}>1+</option>
                                <option value="2" {{ request('bedrooms') == '2' ? 'selected' : '' }}>2+</option>
                                <option value="3" {{ request('bedrooms') == '3' ? 'selected' : '' }}>3+</option>
                                <option value="4" {{ request('bedrooms') == '4' ? 'selected' : '' }}>4+</option>
                                <option value="5" {{ request('bedrooms') == '5' ? 'selected' : '' }}>5+</option>
                            </select>
                        </div>

                        <!-- Bathrooms -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bathrooms</label>
                            <select name="bathrooms" class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">Any</option>
                                <option value="1" {{ request('bathrooms') == '1' ? 'selected' : '' }}>1+</option>
                                <option value="2" {{ request('bathrooms') == '2' ? 'selected' : '' }}>2+</option>
                                <option value="3" {{ request('bathrooms') == '3' ? 'selected' : '' }}>3+</option>
                            </select>
                        </div>

                        <!-- Furnished -->
                        <div class="mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_furnished" value="1" {{ request('is_furnished') ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">Furnished Only</span>
                            </label>
                        </div>

                        <!-- Pets Allowed -->
                        <div class="mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="pets_allowed" value="1" {{ request('pets_allowed') ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">Pets Allowed</span>
                            </label>
                        </div>

                        <!-- Buttons -->
                        <div class="space-y-2">
                            <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 font-semibold">
                                Apply Filters
                            </button>
                            <a href="{{ route('properties.index') }}" class="block w-full text-center bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 font-semibold">
                                Clear Filters
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Properties List -->
            <div class="lg:col-span-3">
                <!-- Sort -->
                <div class="bg-white rounded-lg shadow-md p-4 mb-6">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">{{ $properties->total() }} properties found</span>
                        <form action="{{ route('properties.index') }}" method="GET" class="flex items-center">
                            <!-- Preserve all current filters -->
                            @foreach(request()->except('sort_by') as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endforeach
                            
                            <label class="text-sm text-gray-600 mr-2">Sort by:</label>
                            <select name="sort_by" onchange="this.form.submit()" class="px-3 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500" style="padding-right: 30px;">
                                <option value="latest" {{ request('sort_by') == 'latest' ? 'selected' : '' }}>Newest First</option>
                                <option value="oldest" {{ request('sort_by') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                                <option value="price_low" {{ request('sort_by') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_high" {{ request('sort_by') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                            </select>
                        </form>
                    </div>
                </div>

                <!-- Properties Grid -->
                @if($properties->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                        @foreach($properties as $property)
                            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                                <div class="relative h-48">
                                    @if($property->primaryImage)
                                    <img src="{{ asset('storage/' . $property->images->first()->image_path) }}" alt="{{ $property->title }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                                            <span class="text-gray-500">No Image</span>
                                        </div>
                                    @endif
                                    
                                    @if($property->is_featured)
                                        <span class="absolute top-2 right-2 bg-indigo-600 text-white px-2 py-1 rounded text-xs font-semibold">Featured</span>
                                    @endif
                                    
                                    <span class="absolute top-2 left-2 bg-white text-gray-900 px-2 py-1 rounded text-xs font-semibold">
                                        {{ ucfirst($property->type) }}
                                    </span>
                                </div>
                                <div class="p-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2 truncate">{{ $property->title }}</h3>
                                    
                                    <div class="flex items-center text-sm text-gray-500 mb-3">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        {{ $property->city }}, {{ $property->state }}
                                    </div>
                                    
                                    <div class="flex justify-between items-center text-sm text-gray-600 mb-3">
                                        <span>{{ $property->bedrooms }} Beds</span>
                                        <span>{{ $property->bathrooms }} Baths</span>
                                        <span>{{ number_format($property->area) }} sqft</span>
                                    </div>
                                    
                                    <div class="flex justify-between items-center pt-3 border-t border-gray-200">
                                        <span class="text-xl font-bold text-indigo-600">${{ number_format($property->price) }}<span class="text-sm text-gray-500">/mo</span></span>
                                        <a href="{{ route('properties.show', $property->slug) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-semibold">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="bg-white rounded-lg shadow-md p-4">
                        {{ $properties->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-lg shadow-md p-12 text-center">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No Properties Found</h3>
                        <p class="text-gray-600 mb-4">Try adjusting your filters to find more properties</p>
                        <a href="{{ route('properties.index') }}" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 font-semibold">
                            Clear All Filters
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection