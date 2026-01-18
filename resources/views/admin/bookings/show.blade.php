@extends('layouts.dashboard')

@section('title', 'Booking #' . $booking->id)
@section('page-title', 'Booking Details')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.bookings.index') }}" class="text-indigo-600 hover:text-indigo-700">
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
                    <p class="text-gray-600">Created {{ $booking->created_at->format('M d, Y \a\t h:i A') }}</p>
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
            <div class="flex space-x-4">
                <a href="{{ route('admin.properties.show', $booking->property->id) }}" class="text-indigo-600 hover:text-indigo-700 font-semibold">
                    View Property Details →
                </a>
                <a href="{{ route('properties.show', $booking->property->slug) }}" target="_blank" class="text-indigo-600 hover:text-indigo-700 font-semibold">
                    View on Website →
                </a>
            </div>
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
                <div class="mb-4">
                    <span class="text-sm text-gray-600">Address:</span>
                    <p class="font-semibold text-gray-900">{{ $booking->user->address }}</p>
                </div>
            @endif
            <a href="{{ route('admin.users.show', $booking->user->id) }}" class="block w-full text-center bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200">
                View Tenant Profile
            </a>
        </div>

        <!-- Landlord Info -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Landlord Information</h3>
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-lg">
                    {{ substr($booking->property->owner->name, 0, 1) }}
                </div>
                <div class="ml-3">
                    <h4 class="font-semibold text-gray-900">{{ $booking->property->owner->name }}</h4>
                    <p class="text-sm text-gray-600">{{ $booking->property->owner->email }}</p>
                </div>
            </div>
            <a href="{{ route('admin.users.show', $booking->property->owner->id) }}" class="block w-full text-center bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200">
                View Landlord Profile
            </a>
        </div>

        <!-- Update Status -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Update Booking Status</h3>
            <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST">
                @csrf
                @method('PATCH')
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ $booking->status === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ $booking->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="active" {{ $booking->status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="mb-4" id="rejectionReasonDiv" style="display: none;">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rejection Reason</label>
                    <textarea name="rejection_reason" rows="3" class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 font-semibold">
                    Update Status
                </button>
            </form>

            <script>
                document.querySelector('select[name="status"]').addEventListener('change', function() {
                    const rejectionDiv = document.getElementById('rejectionReasonDiv');
                    if (this.value === 'rejected') {
                        rejectionDiv.style.display = 'block';
                    } else {
                        rejectionDiv.style.display = 'none';
                    }
                });
            </script>
        </div>
    </div>
</div>
@endsection