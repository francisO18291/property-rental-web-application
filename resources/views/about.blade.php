@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">About Us</h1>
        <p class="text-xl text-gray-600">Learn more about our property rental platform</p>
    </div>

    <div class="prose prose-lg max-w-4xl mx-auto">
        <p class="text-gray-700 leading-relaxed mb-6">
            Welcome to {{ config('app.name') }}, your trusted partner in finding the perfect rental property. We are dedicated to connecting tenants with quality properties and helping landlords manage their rentals efficiently.
        </p>

        <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">Our Mission</h2>
        <p class="text-gray-700 leading-relaxed mb-6">
            Our mission is to simplify the rental process for both tenants and landlords. We believe everyone deserves a place to call home, and we're committed to making that search as easy and transparent as possible.
        </p>

        <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">What We Offer</h2>
        <ul class="list-disc list-inside text-gray-700 space-y-3 mb-6">
            <li>Wide selection of verified rental properties</li>
            <li>Easy-to-use search and filtering tools</li>
            <li>Direct communication between tenants and landlords</li>
            <li>Secure booking and payment system</li>
            <li>24/7 customer support</li>
            <li>Property management tools for landlords</li>
        </ul>

        <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">Why Choose Us</h2>
        <p class="text-gray-700 leading-relaxed mb-6">
            With years of experience in the real estate industry, we understand the challenges both tenants and landlords face. Our platform is designed to address these challenges by providing a seamless, user-friendly experience that saves time and reduces stress.
        </p>

        <div class="bg-indigo-50 p-6 rounded-lg mt-8">
            <h3 class="text-xl font-bold text-indigo-900 mb-3">Get Started Today</h3>
            <p class="text-indigo-800 mb-4">
                Whether you're looking for a place to rent or want to list your property, we're here to help.
            </p>
            <div class="space-x-4">
                <a href="{{ route('properties.index') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 font-semibold">
                    Browse Properties
                </a>
                <a href="{{ route('register') }}" class="inline-block bg-white text-indigo-600 px-6 py-3 rounded-md border-2 border-indigo-600 hover:bg-indigo-50 font-semibold">
                    Sign Up
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
