<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class AdminPropertyController extends Controller
{
    

    public function index(Request $request)
    {
        $query = Property::with(['owner', 'primaryImage']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $properties = $query->latest()->paginate(15);

        return view('admin.properties.index', compact('properties'));
    }

    public function show($id)
    {
        $property = Property::with(['owner', 'images', 'amenities', 'bookings.user'])
            ->findOrFail($id);

        return view('admin.properties.show', compact('property'));
    }

    public function destroy($id)
    {
        $property = Property::findOrFail($id);
        $property->delete();

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property deleted successfully.');
    }

    public function toggleFeatured($id)
    {
        $property = Property::findOrFail($id);
        $property->update(['is_featured' => !$property->is_featured]);

        return back()->with('success', 'Property featured status updated.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:available,rented,maintenance',
        ]);

        $property = Property::findOrFail($id);
        $property->update(['status' => $request->status]);

        return back()->with('success', 'Property status updated successfully.');
    }
}