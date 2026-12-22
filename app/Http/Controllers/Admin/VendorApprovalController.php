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
