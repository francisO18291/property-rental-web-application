<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProperties = Property::with(['primaryImage', 'owner'])
            ->featured()
            ->available()
            ->limit(6)
            ->get();

        $recentProperties = Property::with(['primaryImage', 'owner'])
            ->available()
            ->latest()
            ->limit(8)
            ->get();

        return view('home', compact('featuredProperties', 'recentProperties'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}
