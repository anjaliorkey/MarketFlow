<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckVendorApproval
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
       
     // Step 1: Get logged-in user
        $user = auth()->user();

        // Step 2: Check vendor approval status
        if ($user->vendor_status === 'pending') {
            return redirect()->route('auth.common-login')
                ->with('error', 'Your vendor account is waiting for admin approval.');
        }

        if ($user->vendor_status === 'rejected') {
            return redirect()->route('auth.common-login')
                ->with('error', 'Your vendor application has been rejected.');
        }

        if ($user->vendor_status !== 'approved') {
            abort(403, 'Unauthorized access.');
        }

        // Step 3: Allow approved vendor
        return $next($request);
    }
}
