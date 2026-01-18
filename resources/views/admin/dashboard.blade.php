@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Users -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-1">Total Users</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-9.75M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
        </div>
        <div class="mt-4 text-sm">
            <span class="text-gray-600">Landlords: </span>
            <span class="font-semibold text-gray-900">{{ $stats['total_landlords'] }}</span>
            <span class="text-gray-600 ml-3">Tenants: </span>
            <span class="font-semibold text-gray-900">{{ $stats['total_tenants'] }}</span>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-600 mb-1">New Messages</p>
            <p class="text-3xl font-bold text-gray-900">{{ \App\Models\ContactMessage::where('status', 'new')->count() }}</p>
        </div>
        <div class="bg-purple-100 p-3 rounded-full">
            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
        </div>
    </div>
    <div class="mt-4">
        <a href="{{ route('admin.contacts.index') }}" class="text-indigo-600 hover:text-indigo-700 text-sm font-semibold">
            View All Messages →
        </a>
    </div>
</div>

    <!-- Total Properties -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-1">Total Properties</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_properties'] }}</p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
        </div>
        <div class="mt-4 text-sm">
            <span class="text-green-600 font-semibold">{{ $stats['available_properties'] }}</span>
            <span class="text-gray-600"> Available</span>
            <span class="text-red-600 font-semibold ml-3">{{ $stats['rented_properties'] }}</span>
            <span class="text-gray-600"> Rented</span>
        </div>
    </div>

    <!-- Total Bookings -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-1">Total Bookings</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_bookings'] }}</p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full">
                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
        </div>
        <div class="mt-4 text-sm">
            <span class="text-yellow-600 font-semibold">{{ $stats['pending_bookings'] }}</span>
            <span class="text-gray-600"> Pending</span>
            <span class="text-green-600 font-semibold ml-3">{{ $stats['active_bookings'] }}</span>
            <span class="text-gray-600"> Active</span>
        </div>
    </div>

    <!-- Total Revenue -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-1">Total Revenue</p>
                <p class="text-3xl font-bold text-gray-900">${{ number_format($stats['total_revenue']) }}</p>
            </div>
            <div class="bg-yellow-100 p-3 rounded-full">
                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
        <div class="mt-4 text-sm text-gray-600">
            From completed payments
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Bookings -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Recent Bookings</h3>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($recentBookings as $booking)
                <div class="px-6 py-4 hover:bg-gray-50">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h4 class="font-semibold text-gray-900">{{ $booking->property->title }}</h4>
                            <p class="text-sm text-gray-600">by {{ $booking->user->name }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                            @if($booking->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($booking->status === 'approved') bg-blue-100 text-blue-800
                            @elseif($booking->status === 'active') bg-green-100 text-green-800
                            @elseif($booking->status === 'completed') bg-gray-100 text-gray-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>{{ $booking->created_at->diffForHumans() }}</span>
                        <a href="{{ route('admin.bookings.show', $booking->id) }}" class="text-indigo-600 hover:text-indigo-700">
                            View Details →
                        </a>
                    </div>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-gray-500">
                    No recent bookings
                </div>
            @endforelse
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            <a href="{{ route('admin.bookings.index') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold text-sm">
                View All Bookings →
            </a>
        </div>
    </div>

    <!-- Recent Properties -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Recent Properties</h3>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($recentProperties as $property)
                <div class="px-6 py-4 hover:bg-gray-50">
                    <div class="flex items-center">
                        @if($property->primaryImage)
                            <img src="{{ asset('storage/' . $property->primaryImage->image_path) }}" alt="{{ $property->title }}" class="w-16 h-16 object-cover rounded">
                        @else
                            <div class="w-16 h-16 bg-gray-300 rounded flex items-center justify-center">
                                <span class="text-gray-500 text-xs">No Image</span>
                            </div>
                        @endif
                        <div class="ml-4 flex-1">
                            <h4 class="font-semibold text-gray-900">{{ $property->title }}</h4>
                            <p class="text-sm text-gray-600">by {{ $property->owner->name }}</p>
                            <div class="flex items-center mt-1">
                                <span class="text-sm font-semibold text-indigo-600">${{ number_format($property->price) }}/mo</span>
                                <span class="mx-2 text-gray-400">•</span>
                                <span class="px-2 py-1 text-xs font-semibold rounded-full
                                    @if($property->status === 'available') bg-green-100 text-green-800
                                    @elseif($property->status === 'rented') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ ucfirst($property->status) }}
                                </span>
                            </div>
                        </div>
                        <a href="{{ route('admin.properties.show', $property->id) }}" class="text-indigo-600 hover:text-indigo-700 text-sm">
                            View →
                        </a>
                    </div>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-gray-500">
                    No recent properties
                </div>
            @endforelse
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            <a href="{{ route('admin.properties.index') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold text-sm">
                View All Properties →
            </a>
        </div>
    </div>
</div>
@endsection