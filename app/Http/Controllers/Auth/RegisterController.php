<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.customer-register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'mobile' => 'required|digits:10|unique:users,mobile',
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
            'terms' => 'accepted',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'mobile' => $validated['mobile'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'vendor_status' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Registration successful! Please login to continue.',
            'redirect' => route('customer.home'),
        ], 201);
    }
   
}
