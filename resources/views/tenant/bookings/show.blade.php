@extends('layouts.dashboard')

@section('title', 'Booking #' . $booking->id)
@section('page-title', 'Booking Details')

@section('content')
<div class="mb-4">
    <a href="{{ route('tenant.bookings.index') }}" class="text-indigo-600 hover:text-indigo-700">
        ← Back to My Bookings
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Booking Status -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Booking #{{ $booking->id }}</h2>
                    <p class="text-gray-600">Requested on {{ $booking->created_at->format('M d, Y \a\t h:i A') }}</p>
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

            <!-- Status Message -->
            @if($booking->status === 'pending')
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                Your booking request is pending approval from the landlord. You will be notified once they respond.
                            </p>
                        </div>
                    </div>
                </div>
            @elseif($booking->status === 'approved')
                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                Great news! Your booking has been approved by the landlord. The rental period will begin on {{ $booking->start_date->format('M d, Y') }}.
                            </p>
                        </div>
                    </div>
                </div>
            @elseif($booking->status === 'active')
                <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-green-700">
                                Your rental is currently active. Enjoy your stay!
                            </p>
                        </div>
                    </div>
                </div>
            @elseif($booking->status === 'rejected')
                <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700">
                                Unfortunately, your booking request was rejected by the landlord.
                            </p>
                        </div>
                    </div>
                </div>
            @elseif($booking->status === 'completed')
                <div class="bg-gray-50 border-l-4 border-gray-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-gray-700">
                                This rental has been completed. Thank you for using our service!
                            </p>
                        </div>
                    </div>
                </div>
            @endif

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
                <label class="block text-sm font-medium text-gray-600 mb-1">Monthly Rent</label>
                <p class="text-3xl font-bold text-indigo-600">${{ number_format($booking->total_amount) }}</p>
            </div>

            @if($booking->message)
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-600 mb-2">Your Message</label>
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
            @if(in_array($booking->status, ['pending', 'approved']))
                <div class="pt-6 border-t border-gray-200">
                    <form action="{{ route('tenant.bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full bg-red-600 text-white px-6 py-3 rounded-md hover:bg-red-700 font-semibold">
                            Cancel Booking
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Property Details -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Property Details</h3>
            
            <!-- Property Images -->
            @if($booking->property->images->count() > 0)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $booking->property->images->first()->image_path) }}" alt="{{ $booking->property->title }}" class="w-full h-64 object-cover rounded-lg">
                </div>
            @endif

            <h4 class="text-xl font-semibold text-gray-900 mb-2">{{ $booking->property->title }}</h4>
            <p class="text-gray-600 mb-4">{{ $booking->property->description }}</p>

            <div class="grid grid-cols-4 gap-4 mb-4">
                <div class="text-center">
                    <div class="text-xl font-bold text-gray-900">{{ $booking->property->bedrooms }}</div>
                    <div class="text-xs text-gray-600">Bedrooms</div>
                </div>
                <div class="text-center">
                    <div class="text-xl font-bold text-gray-900">{{ $booking->property->bathrooms }}</div>
                    <div class="text-xs text-gray-600">Bathrooms</div>
                </div>
                <div class="text-center">
                    <div class="text-xl font-bold text-gray-900">{{ number_format($booking->property->area) }}</div>
                    <div class="text-xs text-gray-600">Sq Ft</div>
                </div>
                <div class="text-center">
                    <div class="text-xl font-bold text-gray-900">{{ ucfirst($booking->property->type) }}</div>
                    <div class="text-xs text-gray-600">Type</div>
                </div>
            </div>

            <div class="mb-4">
                <h5 class="font-semibold text-gray-900 mb-2">Location</h5>
                <p class="text-gray-700">{{ $booking->property->address }}</p>
                <p class="text-gray-700">{{ $booking->property->city }}, {{ $booking->property->state }} {{ $booking->property->zip_code }}</p>
            </div>

            @if($booking->property->amenities->count() > 0)
                <div>
                    <h5 class="font-semibold text-gray-900 mb-2">Amenities</h5>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($booking->property->amenities as $amenity)
                            <div class="flex items-center text-sm">
                                <svg class="w-4 h-4 text-indigo-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                {{ $amenity->name }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-4">
                <a href="{{ route('properties.show', $booking->property->slug) }}" target="_blank" class="text-indigo-600 hover:text-indigo-700 font-semibold">
                    View Full Property Details →
                </a>
            </div>
        </div>

        <!-- Leave Review -->
        @if($booking->status === 'completed' && !$booking->review)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Leave a Review</h3>
                <form action="{{ route('reviews.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="property_id" value="{{ $booking->property->id }}">
                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rating *</label>
                        <div class="flex space-x-2">
                            @for($i = 1; $i <= 5; $i++)
                                <label class="cursor-pointer">
                                    <input type="radio" name="rating" value="{{ $i }}" required class="hidden peer">
                                    <svg class="w-8 h-8 text-gray-300 peer-checked:text-yellow-400 hover:text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                </label>
                            @endfor
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Your Review *</label>
                        <textarea name="comment" rows="4" required class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Share your experience with this property..."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 font-semibold">
                        Submit Review
                    </button>
                </form>
            </div>
        @elseif($booking->review)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Your Review</h3>
                <div class="flex items-center mb-2">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= $booking->review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                    @endfor
                    <span class="ml-2 text-sm text-gray-600">{{ $booking->review->created_at->format('M d, Y') }}</span>
                </div>
                <p class="text-gray-700">{{ $booking->review->comment }}</p>
            </div>
        @endif

        <!-- Payment History -->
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
        <!-- Landlord Info -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Landlord Information</h3>
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-lg">
                    {{ substr($booking->property->owner->name, 0, 1) }}
                </div>
                <div class="ml-3">
                    <h4 class="font-semibold text-gray-900">{{ $booking->property->owner->name }}</h4>
                    <p class="text-sm text-gray-600">Property Owner</p>
                </div>
            </div>
            <div class="space-y-2 text-sm">
                <div>
                    <span class="text-gray-600">Email:</span>
                    <p class="font-semibold text-gray-900">{{ $booking->property->owner->email }}</p>
                </div>
                @if($booking->property->owner->phone)
                    <div>
                        <span class="text-gray-600">Phone:</span>
                        <p class="font-semibold text-gray-900">{{ $booking->property->owner->phone }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Booking Summary -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Booking Summary</h3>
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
                    <span class="text-gray-600">Requested:</span>
                    <span class="font-semibold text-gray-900">{{ $booking->created_at->format('M d, Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Move-in Date:</span>
                    <span class="font-semibold text-gray-900">{{ $booking->start_date->format('M d, Y') }}</span>
                </div>
                @if($booking->getDurationInMonths())
                    <div class="flex justify-between">
                        <span class="text-gray-600">Duration:</span>
                        <span class="font-semibold text-gray-900">{{ $booking->getDurationInMonths() }} months</span>
                    </div>
                @endif
                <div class="flex justify-between pt-3 border-t border-gray-200">
                    <span class="text-gray-600">Monthly Rent:</span>
                    <span class="font-bold text-indigo-600">${{ number_format($booking->total_amount) }}</span>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Need Help?</h3>
        <p class="text-sm text-gray-600 mb-4">
            If you have any questions or concerns about your booking, please contact support.
        </p>
        <a href="{{ route('contact') }}" class="block w-full bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 text-center font-semibold">
            Contact Support
        </a>
    </div>
</div>
�
@endsection