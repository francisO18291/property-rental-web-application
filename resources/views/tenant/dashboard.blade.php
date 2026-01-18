@extends('layouts.dashboard')

@section('title', 'Tenant Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Bookings -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-1">Total Bookings</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_bookings'] }}</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
        </div>
        <div class="mt-4 text-sm text-gray-600">
            All your booking requests
        </div>
    </div>

    <!-- Pending Bookings -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-1">Pending</p>
                <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending_bookings'] }}</p>
            </div>
            <div class="bg-yellow-100 p-3 rounded-full">
                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
        <div class="mt-4 text-sm text-gray-600">
            Awaiting landlord approval
        </div>
    </div>

    <!-- Active Bookings -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-1">Active</p>
                <p class="text-3xl font-bold text-green-600">{{ $stats['active_bookings'] }}</p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
        <div class="mt-4 text-sm text-gray-600">
            Current active rentals
        </div>
    </div>

    <!-- Completed Bookings -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-1">Completed</p>
                <p class="text-3xl font-bold text-gray-600">{{ $stats['completed_bookings'] }}</p>
            </div>
            <div class="bg-gray-100 p-3 rounded-full">
                <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
        </div>
        <div class="mt-4 text-sm text-gray-600">
            Past rentals
        </div>
    </div>
</div>

<!-- Active Rentals -->
@if($activeBookings->count() > 0)
    <div class="mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">My Active Rentals</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($activeBookings as $booking)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="relative h-48">
                        @if($booking->property->primaryImage)
                            <img src="{{ asset('storage/' . $booking->property->primaryImage->image_path) }}" alt="{{ $booking->property->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                                <span class="text-gray-500">No Image</span>
                            </div>
                        @endif
                        <span class="absolute top-3 right-3 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            Active
                        </span>
                    </div>
                    
                    <div class="p-5">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $booking->property->title }}</h3>
                        <p class="text-sm text-gray-600 mb-3">{{ $booking->property->city }}, {{ $booking->property->state }}</p>
                        
                        <div class="space-y-2 mb-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Landlord:</span>
                                <span class="font-semibold text-gray-900">{{ $booking->property->owner->name }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Start Date:</span>
                                <span class="font-semibold text-gray-900">{{ $booking->start_date->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Monthly Rent:</span>
                                <span class="font-semibold text-indigo-600">${{ number_format($booking->total_amount) }}</span>
                            </div>
                        </div>
                        
                        <a href="{{ route('tenant.bookings.show', $booking->id) }}" class="block w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-center font-semibold">
                            View Details
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<!-- Recent Bookings -->
<div class="bg-white rounded-lg shadow-md">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Recent Booking Requests</h3>
    </div>
    <div class="divide-y divide-gray-200">
        @forelse($recentBookings as $booking)
            <div class="px-6 py-4 hover:bg-gray-50">
                <div class="flex items-center">
                    @if($booking->property->primaryImage)
                        <img src="{{ asset('storage/' . $booking->property->primaryImage->image_path) }}" alt="{{ $booking->property->title }}" class="w-20 h-20 object-cover rounded">
                    @else
                        <div class="w-20 h-20 bg-gray-300 rounded flex items-center justify-center">
                            <span class="text-gray-500 text-xs">No Image</span>
                        </div>
                    @endif
                    
                    <div class="ml-4 flex-1">
                        <h4 class="font-semibold text-gray-900">{{ $booking->property->title }}</h4>
                        <p class="text-sm text-gray-600">{{ $booking->property->city }}, {{ $booking->property->state }}</p>
                        <div class="flex items-center mt-1">
                            <span class="text-sm font-semibold text-indigo-600">${{ number_format($booking->total_amount) }}/mo</span>
                            <span class="mx-2 text-gray-400">•</span>
                            <span class="text-sm text-gray-500">{{ $booking->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    
                    <div class="text-right">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full
                            @if($booking->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($booking->status === 'approved') bg-blue-100 text-blue-800
                            @elseif($booking->status === 'active') bg-green-100 text-green-800
                            @elseif($booking->status === 'completed') bg-gray-100 text-gray-800
                            @elseif($booking->status === 'rejected') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst($booking->status) }}
                        </span>
                        <a href="{{ route('tenant.bookings.show', $booking->id) }}" class="block mt-2 text-indigo-600 hover:text-indigo-700 text-sm font-semibold">
                            View Details →
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="px-6 py-12 text-center">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">No bookings yet</h3>
                <p class="text-gray-600 mb-4">Start by browsing available properties</p>
                <a href="{{ route('properties.index') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 font-semibold">
                    Browse Properties
                </a>
            </div>
        @endforelse
    </div>
    @if($recentBookings->count() > 0)
        <div class="px-6 py-4 border-t border-gray-200">
            <a href="{{ route('tenant.bookings.index') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold text-sm">
                View All Bookings →
            </a>
        </div>
    @endif
</div>

<!-- Quick Actions -->
<div class="mt-8 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg shadow-md p-6 text-white">
    <div class="flex justify-between items-center">
        <div>
            <h3 class="text-xl font-bold mb-2">Looking for a new place?</h3>
            <p class="text-indigo-100">Browse our collection of verified rental properties</p>
        </div>
        <a href="{{ route('properties.index') }}" class="bg-white text-indigo-600 px-6 py-3 rounded-md hover:bg-indigo-50 font-semibold whitespace-nowrap">
            Browse Properties
        </a>
    </div>
</div>
@endsection