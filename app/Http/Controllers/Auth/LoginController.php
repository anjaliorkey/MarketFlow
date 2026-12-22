<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
     public function index()
    {
        return view('auth.common-login');
    }

    public function store(Request $request)
{
    // Step 1: Validate login fields
    $validated = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);


    // Step 2: Check email and password
    if (!Auth::attempt($validated, $request->boolean('remember'))) {

        return response()->json([
            'errors' => [
                'email' => ['Invalid email or password.']
            ]
        ], 422);
    }


    // Step 3: Regenerate session
    $request->session()->regenerate();


    // Step 4: Get logged-in user
    $user = Auth::user();


    // Step 5: Check user role
    if ($user->role == 'admin') {

        $redirect = url('/admin/dashboard');

    } elseif ($user->role == 'vendor') {

        // Check vendor approval status
        if ($user->vendor_status == 'approved') {

            $redirect = url('/vendor/dashboard');

        } else {

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return response()->json([
                'errors' => [
                    'email' => ['Your vendor account is not approved yet.']
                ]
            ], 403);

        }

    } elseif ($user->role == 'customer') {

        $redirect = route('customer.home');

    } else {

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'errors' => [
                'email' => ['Invalid user role.']
            ]
        ], 403);

    }


    // Step 6: Return successful response
    return response()->json([
        'success' => true,
        'message' => 'Login successful!',
        'redirect' => $redirect
    ]);


   

    

}



public function logout(Request $request)
{
    // Step 1: Log out the current user
    Auth::logout();

    // Step 2: Invalidate the session
    $request->session()->invalidate();

    // Step 3: Regenerate CSRF token
    $request->session()->regenerateToken();

    // Step 4: Redirect to login page
    return redirect()->route('auth.common-login')
        ->with('success', 'You have logged out successfully.');
}


























}
