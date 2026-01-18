<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantDashboardController extends Controller
{
    
    public function index()
    {
        $userId = Auth::id();

        $stats = [
            'total_bookings' => Booking::where('user_id', $userId)->count(),
            'pending_bookings' => Booking::where('user_id', $userId)->where('status', 'pending')->count(),
            'active_bookings' => Booking::where('user_id', $userId)->where('status', 'active')->count(),
            'completed_bookings' => Booking::where('user_id', $userId)->where('status', 'completed')->count(),
        ];

        $activeBookings = Booking::with(['property.primaryImage', 'property.owner'])
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->latest()
            ->get();

        $recentBookings = Booking::with(['property.primaryImage'])
            ->where('user_id', $userId)
            ->latest()
            ->limit(5)
            ->get();

        return view('tenant.dashboard', compact('stats', 'activeBookings', 'recentBookings'));
    }
}