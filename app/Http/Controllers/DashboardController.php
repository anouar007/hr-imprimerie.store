<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function index()
        {
            // Ensure 'client' role exists (optional safety check)
            if (! Role::where('name', 'client')->where('guard_name', 'web')->exists()) {
                // Optionally create it or handle gracefully
                $clientCount = 0;
            } else {
                $clientCount = User::role('client')->count();
            }

            $stats = [
                'products' => \App\Models\Product::count(),
                'clients' => $clientCount,
                'sales_today' => 0,
                'staff_present' => 0,
            ];

            return view('dashboard.index', compact('stats'));
        }
}