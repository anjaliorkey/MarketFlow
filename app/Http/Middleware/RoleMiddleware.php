<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
       // Step 1: Check user login
        if (!Auth::check()) {
            return redirect()->route('auth.common-login');
        }

        // Step 2: Get logged-in user
        $user = Auth::user();

        // Step 3: Check user role
        if ($user->role !== $role) {
            abort(403, 'Unauthorized Access');
        }

        // Step 4: Allow access
        return $next($request);
    }
    
    }

