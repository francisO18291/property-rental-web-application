
@php
    $user = auth()->user();
    $role = $user->role;
@endphp

<aside class="w-64 bg-indigo-900 text-white min-h-screen">
    <div class="p-6">
        <a href="{{ route('home') }}" class="text-2xl font-bold">{{ config('app.name') }}</a>
        <p class="text-indigo-300 text-sm mt-1">{{ ucfirst($role) }} Dashboard</p>
    </div>

    <nav class="mt-6">
        @if($role === 'admin')
            <!-- Admin Menu -->
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-6 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-800 border-l-4 border-white' : 'hover:bg-indigo-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Dashboard
            </a>
            <a href="{{ route('admin.properties.index') }}" class="flex items-center px-6 py-3 {{ request()->routeIs('admin.properties.*') ? 'bg-indigo-800 border-l-4 border-white' : 'hover:bg-indigo-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                Properties
            </a>
            <a href="{{ route('admin.bookings.index') }}" class="flex items-center px-6 py-3 {{ request()->routeIs('admin.bookings.*') ? 'bg-indigo-800 border-l-4 border-white' : 'hover:bg-indigo-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                Bookings
            </a>
            <a href="{{ route('admin.users.index') }}" class="flex items-center px-6 py-3 {{ request()->routeIs('admin.users.*') ? 'bg-indigo-800 border-l-4 border-white' : 'hover:bg-indigo-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-9.75M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                Users
            </a>
            <a href="{{ route('admin.contacts.index') }}" class="flex items-center px-6 py-3 {{ request()->routeIs('admin.contacts.*') ? 'bg-indigo-800 border-l-4 border-white' : 'hover:bg-indigo-800' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
    </svg>
    Contact Messages
    @php
        $newMessages = \App\Models\ContactMessage::where('status', 'new')->count();
    @endphp
    @if($newMessages > 0)
        <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">{{ $newMessages }}</span>
    @endif
</a>

        @elseif($role === 'landlord')
            <!-- Landlord Menu -->
            <a href="{{ route('landlord.dashboard') }}" class="flex items-center px-6 py-3 {{ request()->routeIs('landlord.dashboard') ? 'bg-indigo-800 border-l-4 border-white' : 'hover:bg-indigo-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Dashboard
            </a>
            <a href="{{ route('landlord.properties.index') }}" class="flex items-center px-6 py-3 {{ request()->routeIs('landlord.properties.index') ? 'bg-indigo-800 border-l-4 border-white' : 'hover:bg-indigo-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                My Properties
            </a>
            <a href="{{ route('landlord.properties.create') }}" class="flex items-center px-6 py-3 {{ request()->routeIs('landlord.properties.create') ? 'bg-indigo-800 border-l-4 border-white' : 'hover:bg-indigo-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Property
            </a>
            <a href="{{ route('landlord.bookings.index') }}" class="flex items-center px-6 py-3 {{ request()->routeIs('landlord.bookings.*') ? 'bg-indigo-800 border-l-4 border-white' : 'hover:bg-indigo-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                Bookings
            </a>

        @elseif($role === 'tenant')
            <!-- Tenant Menu -->
            <a href="{{ route('tenant.dashboard') }}" class="flex items-center px-6 py-3 {{ request()->routeIs('tenant.dashboard') ? 'bg-indigo-800 border-l-4 border-white' : 'hover:bg-indigo-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Dashboard
            </a>
            <a href="{{ route('tenant.bookings.index') }}" class="flex items-center px-6 py-3 {{ request()->routeIs('tenant.bookings.*') ? 'bg-indigo-800 border-l-4 border-white' : 'hover:bg-indigo-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                My Bookings
            </a>
            <a href="{{ route('properties.index') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Browse Properties
            </a>
        @endif

        <!-- Common Links -->
        <div class="border-t border-indigo-800 mt-6 pt-6">
            <a href="{{ route('home') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Back to Website
            </a>
        </div>
    </nav>
</aside>