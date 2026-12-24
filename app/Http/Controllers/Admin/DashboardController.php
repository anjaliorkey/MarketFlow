<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
class DashboardController extends Controller
{
    //

      public function index()
    {
        // Total Customers
        $totalCustomers = User::where('role', 'customer')->count();

        // Total Vendors
        $totalVendors = User::where('role', 'vendor')->count();

        // Pending Vendors
        $pendingVendors = User::where('role', 'vendor')
            ->where('vendor_status', 'pending')
            ->count();

        // Rejected Vendors
        $rejectedVendors = User::where('role', 'vendor')
            ->where('vendor_status', 'rejected')
            ->count();

        // Recent Vendor Registrations
        $recentVendors = User::with('vendor')
            ->where('role', 'vendor')
            ->latest()
            ->take(5)
            ->get();

        // Send data to dashboard
        return view('admin.dashboard', compact(
            'totalCustomers',
            'totalVendors',
            'pendingVendors',
            'rejectedVendors',
            'recentVendors'
        ));
    }
}
