<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LandlordDashboardController extends Controller
{
    

    public function index()
    {
        $userId = Auth::id();

        $stats = [
            'total_properties' => Property::where('user_id', $userId)->count(),
            'available_properties' => Property::where('user_id', $userId)->where('status', 'available')->count(),
            'rented_properties' => Property::where('user_id', $userId)->where('status', 'rented')->count(),
            'total_bookings' => Booking::whereHas('property', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })->count(),
            'pending_bookings' => Booking::whereHas('property', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })->where('status', 'pending')->count(),
            'active_bookings' => Booking::whereHas('property', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })->where('status', 'active')->count(),
        ];

        $recentBookings = Booking::with(['property', 'user'])
            ->whereHas('property', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->latest()
            ->limit(5)
            ->get();

        $properties = Property::where('user_id', $userId)
            ->with(['primaryImage'])
            ->latest()
            ->limit(5)
            ->get();

        return view('landlord.dashboard', compact('stats', 'recentBookings', 'properties'));
    }
}
