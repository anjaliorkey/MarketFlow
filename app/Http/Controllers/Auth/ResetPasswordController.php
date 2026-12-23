<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class ResetPasswordController extends Controller
{
    //
    // Update User Password
    public function reset(Request $request)
    {
        // Step 1: Validate form data
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Step 2: Reset password using Laravel Password Broker
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),

            function ($user, $password) {

                // User model's hashed cast will hash this password.
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                // Fire password reset event
                event(new PasswordReset($user));
            }
        );

        // Step 3: Return response
        return $status === Password::PASSWORD_RESET
            ? redirect()->route('auth.common-login')
                ->with('status', 'Your password has been reset successfully. Please log in.')
            : back()->withErrors(['email' => [__($status)]]);
    }
}
