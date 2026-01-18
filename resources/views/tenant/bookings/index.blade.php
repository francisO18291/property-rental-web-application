@extends('layouts.dashboard')

@section('title', 'My Bookings')
@section('page-title', 'My Bookings')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <div class="flex-1 max-w-md">
            <form action="{{ route('tenant.bookings.index') }}" method="GET" class="flex gap-2">
                <select name="status" class="flex-1 px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700">
                    Filter
                </button>
            </form>
        </div>
        <a href="{{ route('properties.index') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 font-semibold">
            Browse Properties
        </a>
    </div>
</div>

@if($bookings->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($bookings as $booking)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                <div class="relative h-48">
                    @if($booking->property->primaryImage)
                        <img src="{{ asset('storage/' . $booking->property->primaryImage->image_path) }}" alt="{{ $booking->property->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                            <span class="text-gray-500">No Image</span>
                        </div>
                    @endif
                    <span class="absolute top-3 right-3 px-3 py-1 text-xs font-semibold rounded-full
                        @if($booking->status === 'pending') bg-yellow-500 text-white
                        @elseif($booking->status === 'approved') bg-blue-500 text-white
                        @elseif($booking->status === 'active') bg-green-500 text-white
                        @elseif($booking->status === 'completed') bg-gray-500 text-white
                        @elseif($booking->status === 'rejected') bg-red-500 text-white
                        @else bg-gray-500 text-white
                        @endif">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>
                
                <div class="p-5">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $booking->property->title }}</h3>
                    <p class="text-sm text-gray-600 mb-3">{{ $booking->property->city }}, {{ $booking->property->state }}</p>
                    
                    <div class="space-y-2 mb-4 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Booking ID:</span>
                            <span class="font-semibold text-gray-900">#{{ $booking->id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Start Date:</span>
                            <span class="font-semibold text-gray-900">{{ $booking->start_date->format('M d, Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Monthly Rent:</span>
                            <span class="font-semibold text-indigo-600">${{ number_format($booking->total_amount) }}</span>
                        </div>
                    </div>
                    
                    <div class="flex gap-2">
                        <a href="{{ route('tenant.bookings.show', $booking->id) }}" class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-center text-sm font-semibold">
                            View Details
                        </a>
                        @if(in_array($booking->status, ['pending', 'approved']))
                            <form action="{{ route('tenant.bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 text-sm font-semibold">
                                    Cancel
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $bookings->links() }}
    </div>
@else
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
        </svg>
        <h3 class="text-xl font-semibold text-gray-900 mb-2">No Bookings Yet</h3>
        <p class="text-gray-600 mb-4">You haven't made any booking requests yet.</p>
        <a href="{{ route('properties.index') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 font-semibold">
            Browse Properties
        </a>
    </div>
@endif
@endsection