<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class VendorController extends Controller
{
      public function index()
    {
        return view('auth.vendor-register');
    }

         public function store(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|min:3|max:255',
            'business_address' => 'required|string|min:3|max:1000',
            'business_description' => 'required|string|min:3|max:1000',

            'owner_name' => 'required|string|min:3|max:255',
            'owner_email' => 'required|email|max:255|unique:users,email',
            'owner_mobile' => 'required|digits:10|unique:users,mobile',

            'owner_password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],

            'terms' => 'accepted',
        ]);

        DB::transaction(function () use ($validated) {

            $user = User::create([
                'name' => $validated['owner_name'],
                'email' => $validated['owner_email'],
                'mobile' => $validated['owner_mobile'],
                'password' => $validated['owner_password'],
                'role' => 'vendor',
                'vendor_status' => 'pending',
            ]);

            $user->vendor()->create([
                'business_name' => $validated['business_name'],
                'business_address' => $validated['business_address'],
                'business_description' => $validated['business_description'],
            ]);

        });

        return response()->json([
            'success' => true,
            'message' => 'Vendor registration successful! Your account is pending admin approval.',
            'redirect' => route('auth.common-login'),
        ], 201);
    }

}
