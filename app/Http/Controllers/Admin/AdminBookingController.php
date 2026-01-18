<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    

    public function index(Request $request)
    {
        $query = Booking::with(['property', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('property', function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        $bookings = $query->latest()->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show($id)
    {
        $booking = Booking::with(['property.owner', 'user', 'payments'])
            ->findOrFail($id);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,active,completed,cancelled',
            'rejection_reason' => 'required_if:status,rejected',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update([
            'status' => $request->status,
            'rejection_reason' => $request->rejection_reason,
        ]);

        // Update property status if booking is approved or active
        if (in_array($request->status, ['approved', 'active'])) {
            $booking->property->update(['status' => 'rented']);
        } elseif (in_array($request->status, ['cancelled', 'completed'])) {
            $booking->property->update(['status' => 'available']);
        }

        return back()->with('success', 'Booking status updated successfully.');
    }
}
