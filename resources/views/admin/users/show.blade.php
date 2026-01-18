@extends('layouts.dashboard')

@section('title', $user->name)
@section('page-title', 'User Profile')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.users.index') }}" class="text-indigo-600 hover:text-indigo-700">
        ← Back to Users
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- User Info -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-center mb-6">
                <div class="w-24 h-24 bg-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-3xl mx-auto mb-4">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
                <span class="inline-block px-3 py-1 mt-2 text-sm font-semibold rounded-full
                    @if($user->role === 'admin') bg-purple-100 text-purple-800
                    @elseif($user->role === 'landlord') bg-blue-100 text-blue-800
                    @else bg-green-100 text-green-800
                    @endif">
                    {{ ucfirst($user->role) }}
                </span>
            </div>

            <div class="space-y-3 text-sm">
                <div>
                    <label class="block text-gray-600 mb-1">Email</label>
                    <p class="font-semibold text-gray-900">{{ $user->email }}</p>
                </div>
                @if($user->phone)
                    <div>
                        <label class="block text-gray-600 mb-1">Phone</label>
                        <p class="font-semibold text-gray-900">{{ $user->phone }}</p>
                    </div>
                @endif
                @if($user->address)
                    <div>
                        <label class="block text-gray-600 mb-1">Address</label>
                        <p class="font-semibold text-gray-900">{{ $user->address }}</p>
                    </div>
                @endif
                <div>
                    <label class="block text-gray-600 mb-1">Member Since</label>
                    <p class="font-semibold text-gray-900">{{ $user->created_at->format('M d, Y') }}</p>
                </div>
            </div>

            @if($user->role !== 'admin')
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 font-semibold">
                            Delete User
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <!-- Activity -->
    <div class="lg:col-span-2 space-y-6">
        @if($user->role === 'landlord')
            <!-- Properties -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Properties ({{ $user->properties->count() }})</h3>
                @if($user->properties->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($user->properties as $property)
                            <div class="border border-gray-200 rounded-lg p-4 hover:border-indigo-300 transition">
                                <div class="flex items-center mb-3">
                                    @if($property->primaryImage)
                                        <img src="{{ asset('storage/' . $property->primaryImage->image_path) }}" alt="{{ $property->title }}" class="w-16 h-16 object-cover rounded">
                                    @else
                                        <div class="w-16 h-16 bg-gray-300 rounded flex items-center justify-center">
                                            <span class="text-gray-500 text-xs">No Image</span>
                                        </div>
                                    @endif
                                    <div class="ml-3 flex-1">
                                        <h4 class="font-semibold text-gray-900">{{ $property->title }}</h4>
                                        <p class="text-sm text-gray-600">{{ $property->city }}</p>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-indigo-600 font-semibold">${{ number_format($property->price) }}/mo</span>
                                    <a href="{{ route('admin.properties.show', $property->id) }}" class="text-indigo-600 hover:text-indigo-700 text-sm">
                                        View →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No properties listed yet.</p>
                @endif
            </div>
        @endif
        
        <!-- Bookings -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                @if($user->role === 'tenant')
                    Booking History ({{ $user->bookings->count() }})
                @else
                    Recent Activity
                @endif
            </h3>
            @if($user->bookings->count() > 0)
                <div class="space-y-3">
                    @foreach($user->bookings->take(5) as $booking)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900">{{ $booking->property->title }}</h4>
                                    <p class="text-sm text-gray-600">{{ $booking->property->city }}, {{ $booking->property->state }}</p>
                                    <p class="text-sm text-gray-500 mt-1">{{ $booking->start_date->format('M d, Y') }}</p>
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
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}" class="block mt-2 text-indigo-600 hover:text-indigo-700 text-sm">
                                        View →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No bookings yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection