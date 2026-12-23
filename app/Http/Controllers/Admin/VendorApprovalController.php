<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vendor;
class VendorApprovalController extends Controller
{
    //
     public function index()
    {
        $vendors = Vendor::with('user')
            ->whereHas('user', function ($query) {
                $query->where('vendor_status', 'pending');
            })
            ->latest()
            ->get();

        return view('admin.vendors.index', compact('vendors'));
    }


public function allVendors()
{
    $vendors = Vendor::with('user')
        ->whereHas('user', function ($query) {
            $query->where('role', 'vendor');
        })
        ->latest()
        ->get();

    return view('admin.vendors.all-vendors', compact('vendors'));
}


public function rejectedVendors()
{
    $vendors = Vendor::with('user')
        ->whereHas('user', function ($query) {
            $query->where('vendor_status', 'rejected');
        })
        ->latest()
        ->get();

    return view('admin.vendors.rejected-vendors', compact('vendors'));
}

public function approvedVendors()
{
    $vendors = Vendor::with('user')
        ->whereHas('user', function ($query) {
            $query->where('vendor_status', 'approved');
        })
        ->latest()
        ->get();

    return view('admin.vendors.approved-vendors', compact('vendors'));
}

     
public function approve($id)
{
    $vendor = Vendor::findOrFail($id);

    if ($vendor->user->vendor_status !== 'pending') {
        return back()->with('error', 'This vendor is not pending approval.');
    }

    $vendor->user->update([
        'vendor_status' => 'approved'
    ]);

    return back()->with('success', 'Vendor approved successfully!');
}

public function reject($id)
{
    $vendor = Vendor::findOrFail($id);

    if ($vendor->user->vendor_status !== 'pending') {
        return back()->with('error', 'This vendor is not pending approval.');
    }

    $vendor->user->update([
        'vendor_status' => 'rejected'
    ]);

    return back()->with('success', 'Vendor rejected successfully!');
}



}
