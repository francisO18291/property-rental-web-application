@extends('layouts.dashboard')

@section('title', 'Booking #' . $booking->id)
@section('page-title', 'Booking Details')

@section('content')
<div class="mb-4">
    <a href="{{ route('landlord.bookings.index') }}" class="text-indigo-600 hover:text-indigo-700">
        ← Back to Bookings
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Booking Info -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Booking #{{ $booking->id }}</h2>
                    <p class="text-gray-600">Requested {{ $booking->created_at->format('M d, Y \a\t h:i A') }}</p>
                </div>
                <span class="px-4 py-2 text-sm font-semibold rounded-full
                    @if($booking->status === 'pending') bg-yellow-100 text-yellow-800
                    @elseif($booking->status === 'approved') bg-blue-100 text-blue-800
                    @elseif($booking->status === 'active') bg-green-100 text-green-800
                    @elseif($booking->status === 'completed') bg-gray-100 text-gray-800
                    @elseif($booking->status === 'rejected') bg-red-100 text-red-800
                    @else bg-gray-100 text-gray-800
                    @endif">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>

            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Start Date</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $booking->start_date->format('M d, Y') }}</p>
                </div>
                @if($booking->end_date)
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">End Date</label>
                        <p class="text-lg font-semibold text-gray-900">{{ $booking->end_date->format('M d, Y') }}</p>
                    </div>
                @endif
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-600 mb-1">Total Amount</label>
                <p class="text-3xl font-bold text-indigo-600">${{ number_format($booking->total_amount) }}</p>
            </div>

            @if($booking->message)
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-600 mb-2">Message from Tenant</label>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-700">{{ $booking->message }}</p>
                    </div>
                </div>
            @endif

            @if($booking->rejection_reason)
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-600 mb-2">Rejection Reason</label>
                    <div class="bg-red-50 p-4 rounded-lg">
                        <p class="text-red-700">{{ $booking->rejection_reason }}</p>
                    </div>
                </div>
            @endif

            <!-- Action Buttons -->
            @if($booking->status === 'pending')
                <div class="flex space-x-4 pt-6 border-t border-gray-200">
                    <form action="{{ route('landlord.bookings.approve', $booking->id) }}" method="POST" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700 font-semibold">
                            ✓ Approve Booking
                        </button>
                    </form>
                    <button onclick="document.getElementById('rejectModal').classList.remove('hidden')" class="flex-1 bg-red-600 text-white px-6 py-3 rounded-md hover:bg-red-700 font-semibold">
                        ✗ Reject Booking
                    </button>
                </div>
            @elseif($booking->status === 'approved')
                <div class="pt-6 border-t border-gray-200">
                    <form action="{{ route('landlord.bookings.activate', $booking->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 font-semibold">
                            Start Rental Period
                        </button>
                    </form>
                </div>
            @elseif($booking->status === 'active')
                <div class="pt-6 border-t border-gray-200">
                    <form action="{{ route('landlord.bookings.complete', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to mark this booking as completed?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full bg-gray-600 text-white px-6 py-3 rounded-md hover:bg-gray-700 font-semibold">
                            Mark as Completed
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Property Info -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Property Details</h3>
            <div class="flex items-center mb-4">
                @if($booking->property->primaryImage)
                    <img src="{{ asset('storage/' . $booking->property->primaryImage->image_path) }}" alt="{{ $booking->property->title }}" class="w-24 h-24 object-cover rounded">
                @else
                    <div class="w-24 h-24 bg-gray-300 rounded flex items-center justify-center">
                        <span class="text-gray-500 text-xs">No Image</span>
                    </div>
                @endif
                <div class="ml-4">
                    <h4 class="font-semibold text-gray-900 text-lg">{{ $booking->property->title }}</h4>
                    <p class="text-gray-600">{{ $booking->property->address }}</p>
                    <p class="text-gray-600">{{ $booking->property->city }}, {{ $booking->property->state }}</p>
                    <p class="text-indigo-600 font-semibold mt-1">${{ number_format($booking->property->price) }}/month</p>
                </div>
            </div>
            <a href="{{ route('landlord.properties.show', $booking->property->id) }}" class="text-indigo-600 hover:text-indigo-700 font-semibold">
                View Property Details →
            </a>
        </div>

        <!-- Payments -->
        @if($booking->payments->count() > 0)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Payment History</h3>
                <div class="space-y-3">
                    @foreach($booking->payments as $payment)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-semibold text-gray-900">${{ number_format($payment->amount) }}</p>
                                    <p class="text-sm text-gray-600">{{ ucfirst($payment->payment_method) }}</p>
                                    @if($payment->transaction_id)
                                        <p class="text-xs text-gray-500">Transaction ID: {{ $payment->transaction_id }}</p>
                                    @endif
                                </div>
                                <div class="text-right">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        @if($payment->status === 'completed') bg-green-100 text-green-800
                                        @elseif($payment->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($payment->status === 'failed') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                    <p class="text-xs text-gray-500 mt-1">{{ $payment->created_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Tenant Info -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Tenant Information</h3>
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-lg">
                    {{ substr($booking->user->name, 0, 1) }}
                </div>
                <div class="ml-3">
                    <h4 class="font-semibold text-gray-900">{{ $booking->user->name }}</h4>
                    <p class="text-sm text-gray-600">{{ $booking->user->email }}</p>
                </div>
            </div>
            @if($booking->user->phone)
                <div class="mb-2">
                    <span class="text-sm text-gray-600">Phone:</span>
                    <p class="font-semibold text-gray-900">{{ $booking->user->phone }}</p>
                </div>
            @endif
            @if($booking->user->address)
                <div>
                    <span class="text-sm text-gray-600">Address:</span>
                    <p class="font-semibold text-gray-900">{{ $booking->user->address }}</p>
                </div>
            @endif
        </div>

        <!-- Quick Info -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Information</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Booking ID:</span>
                    <span class="font-semibold text-gray-900">#{{ $booking->id }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Status:</span>
                    <span class="font-semibold text-gray-900">{{ ucfirst($booking->status) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Created:</span>
                    <span class="font-semibold text-gray-900">{{ $booking->created_at->format('M d, Y') }}</span>
                </div>
                @if($booking->getDurationInMonths())
                    <div class="flex justify-between">
                        <span class="text-gray-600">Duration:</span>
                        <span class="font-semibold text-gray-900">{{ $booking->getDurationInMonths() }} months</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Reject Booking</h3>
            <form action="{{ route('landlord.bookings.reject', $booking->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rejection Reason *</label>
                    <textarea name="rejection_reason" rows="4" required class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Please provide a reason for rejection..."></textarea>
                </div>
                <div class="flex space-x-2">
                    <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')" class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                        Reject Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection