<?php

namespace App\Http\Controllers;

use App\Models\Amenity;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Property::with(['primaryImage', 'owner', 'amenities'])
            ->available();

        // Search by keyword
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        // Filter by city
        if ($request->filled('city')) {
            $query->inCity($request->city);
        }

        // Filter by price range
        if ($request->filled('min_price') && $request->filled('max_price')) {
            $query->inPriceRange($request->min_price, $request->max_price);
        }

        // Filter by bedrooms
        if ($request->filled('bedrooms')) {
            $query->withBedrooms($request->bedrooms);
        }

        // Filter by bathrooms
        if ($request->filled('bathrooms')) {
            $query->withBathrooms($request->bathrooms);
        }

        // Filter by furnished
        if ($request->filled('is_furnished')) {
            $query->where('is_furnished', $request->is_furnished);
        }

        // Filter by pets allowed
        if ($request->filled('pets_allowed')) {
            $query->where('pets_allowed', $request->pets_allowed);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'latest');
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'oldest':
                $query->oldest();
                break;
            default:
                $query->latest();
        }

        $properties = $query->paginate(12)->withQueryString();

        $amenities = Amenity::all();
        $propertyTypes = ['apartment', 'house', 'condo', 'townhouse', 'studio', 'villa'];
        $cities = Property::distinct()->pluck('city');

        return view('properties.index', compact('properties', 'amenities', 'propertyTypes', 'cities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $property = Property::with(['images', 'owner', 'amenities', 'reviews.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Increment views
        $property->incrementViews();

        // Get similar properties
        $similarProperties = Property::with(['primaryImage'])
            ->where('id', '!=', $property->id)
            ->where('city', $property->city)
            ->where('type', $property->type)
            ->available()
            ->limit(4)
            ->get();

        return view('properties.show', compact('property', 'similarProperties'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
