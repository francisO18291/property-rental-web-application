<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        // Redirect to appropriate dashboard based on user role
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'landlord':
                return redirect()->route('landlord.dashboard');
            case 'tenant':
                return redirect()->route('tenant.dashboard');
            default:
                abort(403, 'Unauthorized access');
        }
    }
}
