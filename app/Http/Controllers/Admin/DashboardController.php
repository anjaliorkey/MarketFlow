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

        // Send statistics to dashboard view
        return view('admin.dashboard', [
            'totalCustomers' => $totalCustomers,
            'totalVendors' => $totalVendors,
            'pendingVendors' => $pendingVendors,
            'rejectedVendors' => $rejectedVendors,
        ]);
    }
}
