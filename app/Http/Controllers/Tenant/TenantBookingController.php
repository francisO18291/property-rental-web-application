<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantBookingController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Booking::with(['property.primaryImage', 'property.owner'])
            ->where('user_id', Auth::id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->paginate(12);

        return view('tenant.bookings.index', compact('bookings'));
    }

    public function show($id)
    {
        $booking = Booking::with(['property.images', 'property.owner', 'property.amenities', 'payments', 'review'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('tenant.bookings.show', compact('booking'));
    }

    public function cancel($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'approved'])
            ->firstOrFail();

        $booking->update(['status' => 'cancelled']);

        // If property was marked as rented, make it available again
        if ($booking->property->status === 'rented') {
            $booking->property->update(['status' => 'available']);
        }

        return back()->with('success', 'Booking cancelled successfully.');
    }
}