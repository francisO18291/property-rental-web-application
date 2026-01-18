<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LandlordBookingController extends Controller
{
   
    public function index(Request $request)
    {
        $query = Booking::with(['property', 'user'])
            ->whereHas('property', function($q) {
                $q->where('user_id', Auth::id());
            });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('property_id')) {
            $query->where('property_id', $request->property_id);
        }

        $bookings = $query->latest()->paginate(15);

        // Get landlord's properties for filter dropdown
        $properties = Auth::user()->properties;

        return view('landlord.bookings.index', compact('bookings', 'properties'));
    }

    public function show($id)
    {
        $booking = Booking::with(['property', 'user', 'payments'])
            ->whereHas('property', function($q) {
                $q->where('user_id', Auth::id());
            })
            ->findOrFail($id);

        return view('landlord.bookings.show', compact('booking'));
    }

    public function approve($id)
    {
        $booking = Booking::whereHas('property', function($q) {
                $q->where('user_id', Auth::id());
            })
            ->where('status', 'pending')
            ->findOrFail($id);

        $booking->update(['status' => 'approved']);

        // Optionally update property status
        // $booking->property->update(['status' => 'rented']);

        return back()->with('success', 'Booking approved successfully!');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $booking = Booking::whereHas('property', function($q) {
                $q->where('user_id', Auth::id());
            })
            ->where('status', 'pending')
            ->findOrFail($id);

        $booking->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Booking rejected.');
    }

    public function activate($id)
    {
        $booking = Booking::whereHas('property', function($q) {
                $q->where('user_id', Auth::id());
            })
            ->where('status', 'approved')
            ->findOrFail($id);

        $booking->update(['status' => 'active']);
        $booking->property->update(['status' => 'rented']);

        return back()->with('success', 'Booking activated successfully!');
    }

    public function complete($id)
    {
        $booking = Booking::whereHas('property', function($q) {
                $q->where('user_id', Auth::id());
            })
            ->where('status', 'active')
            ->findOrFail($id);

        $booking->update(['status' => 'completed']);
        $booking->property->update(['status' => 'available']);

        return back()->with('success', 'Booking completed successfully!');
    }
}