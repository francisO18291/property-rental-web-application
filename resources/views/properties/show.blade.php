@extends('layouts.app')

@section('title', $property->title)

@section('content')
<div class="bg-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="mb-6">
            <ol class="flex text-sm text-gray-600">
                <li><a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a></li>
                <li class="mx-2">/</li>
                <li><a href="{{ route('properties.index') }}" class="hover:text-indigo-600">Properties</a></li>
                <li class="mx-2">/</li>
                <li class="text-gray-900">{{ $property->title }}</li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Image Gallery -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
                    @if($property->images->count() > 0)
                        <div class="relative">
                            <img src="{{ asset('storage/' . $property->images->first()->image_path) }}" alt="{{ $property->title }}" 
                            class="w-full h-96 object-cover" id="mainImage">
                            
                            @if($property->is_featured)
                                <span class="absolute top-4 right-4 bg-indigo-600 text-white px-3 py-1 rounded-full text-sm font-semibold">Featured</span>
                            @endif
                        </div>
                        
                        @if($property->images->count() > 1)
                            <div class="grid grid-cols-4 gap-2 p-4">
                                @foreach($property->images->take(4) as $image)
                                    <img src="{{ asset('storage/' . $property->images->first()->image_path) }}" alt="{{ $property->title }}" 
                                    class="w-full h-24 object-cover rounded cursor-pointer hover:opacity-75" onclick="document.getElementById('mainImage').src='{{ asset('storage/' . $image->image_path) }}'">
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div class="w-full h-96 bg-gray-300 flex items-center justify-center">
                            <span class="text-gray-500 text-lg">No Images Available</span>
                        </div>
                    @endif
                </div>

                <!-- Property Details -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $property->title }}</h1>
                            <div class="flex items-center text-gray-600">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                {{ $property->address }}, {{ $property->city }}, {{ $property->state }} {{ $property->zip_code }}
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-3xl font-bold text-indigo-600">${{ number_format($property->price) }}</div>
                            <div class="text-sm text-gray-500">per month</div>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="grid grid-cols-4 gap-4 py-4 border-y border-gray-200">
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
                            <div class="text-2xl font-bold text-gray-900">{{ ucfirst($property->type) }}</div>
                            <div class="text-sm text-gray-600">Type</div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mt-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-3">Description</h2>
                        <p class="text-gray-700 leading-relaxed">{{ $property->description }}</p>
                    </div>

                    <!-- Property Features -->
                    <div class="mt-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-3">Property Features</h2>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-gray-700">{{ $property->is_furnished ? 'Furnished' : 'Unfurnished' }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 {{ $property->pets_allowed ? 'text-green-500' : 'text-red-500' }} mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="{{ $property->pets_allowed ? 'M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z' : 'M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z' }}" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-gray-700">{{ $property->pets_allowed ? 'Pets Allowed' : 'No Pets' }}</span>
                            </div>
                            @if($property->floor)
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-gray-700">Floor {{ $property->floor }}</span>
                                </div>
                            @endif
                            @if($property->year_built)
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-gray-700">Built in {{ $property->year_built }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Amenities -->
                    @if($property->amenities->count() > 0)
                        <div class="mt-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-3">Amenities</h2>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach($property->amenities as $amenity)
                                    <div class="flex items-center bg-gray-50 px-3 py-2 rounded">
                                        <svg class="w-5 h-5 text-indigo-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span class="text-gray-700 text-sm">{{ $amenity->name }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Reviews Section -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Reviews & Ratings</h2>
                    
                    @if($property->reviews->count() > 0)
                        <div class="mb-6">
                            <div class="flex items-center mb-2">
                                <div class="text-4xl font-bold text-gray-900 mr-4">{{ number_format($property->averageRating(), 1) }}</div>
                                <div>
                                    <div class="flex items-center mb-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-5 h-5 {{ $i <= $property->averageRating() ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                        @endfor
                                    </div>
                                    <p class="text-sm text-gray-600">{{ $property->totalReviews() }} reviews</p>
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
                    @else
                        <p class="text-gray-500 text-center py-8">No reviews yet. Be the first to review this property!</p>
                    @endif
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Landlord Info -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6 sticky top-4">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Property Owner</h3>
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-lg mr-3">
                            {{ substr($property->owner->name, 0, 1) }}
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">{{ $property->owner->name }}</h4>
                            <p class="text-sm text-gray-600">Landlord</p>
                        </div>
                    </div>

                    @auth
                        @if(auth()->user()->role === 'tenant' && $property->isAvailable())
                            <!-- Booking Form -->
                            <form action="{{ route('bookings.store') }}" method="POST" class="space-y-4">
                                @csrf
                                <input type="hidden" name="property_id" value="{{ $property->id }}">
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                                    <input type="date" name="start_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">End Date (Optional)</label>
                                    <input type="date" name="end_date" min="{{ date('Y-m-d', strtotime('+2 days')) }}" class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Message to Landlord</label>
                                    <textarea name="message" rows="3" class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Tell the landlord about yourself..."></textarea>
                                </div>

                                <button type="submit" class="w-full bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 font-semibold">
                                    Request Booking
                                </button>
                            </form>
                        @elseif(!$property->isAvailable())
                            <div class="bg-red-50 border border-red-200 rounded-md p-4 text-center">
                                <p class="text-red-700 font-semibold">This property is currently not available</p>
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="block w-full bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 font-semibold text-center">
                            Login to Book
                        </a>
                        <p class="text-sm text-gray-600 text-center mt-2">
                            Don't have an account? <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-700">Register</a>
                        </p>
                    @endauth

                    <!-- Property Stats -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-600">Status:</span>
                            <span class="font-semibold {{ $property->status === 'available' ? 'text-green-600' : 'text-red-600' }}">
                                {{ ucfirst($property->status) }}
                            </span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Views:</span>
                            <span class="font-semibold text-gray-900">{{ $property->views }}</span>
                        </div>
                    </div>
                </div>

                <!-- Similar Properties -->
                @if($similarProperties->count() > 0)
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Similar Properties</h3>
                        <div class="space-y-4">
                            @foreach($similarProperties as $similar)
                                <a href="{{ route('properties.show', $similar->slug) }}" class="block hover:bg-gray-50 rounded-lg p-2 transition">
                                    <div class="flex">
                                        @if($similar->primaryImage)
                                            <img src="{{ asset('storage/' . $similar->primaryImage->image_path) }}" alt="{{ $similar->title }}" class="w-20 h-20 object-cover rounded">
                                        @else
                                            <div class="w-20 h-20 bg-gray-300 rounded flex items-center justify-center">
                                                <span class="text-gray-500 text-xs">No Image</span>
                                            </div>
                                        @endif
                                        <div class="ml-3 flex-1">
                                            <h4 class="font-semibold text-gray-900 text-sm mb-1 line-clamp-2">{{ $similar->title }}</h4>
                                            <p class="text-xs text-gray-600 mb-1">{{ $similar->city }}</p>
                                            <p class="text-indigo-600 font-bold text-sm">${{ number_format($similar->price) }}/mo</p>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection