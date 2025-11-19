<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Check if user is an admin (user_type = 2)
        if (auth()->user()->user_type != 2) {
            // If not an admin, redirect to employee dashboard
            if (auth()->user()->user_type == 1) {
                return redirect()->route('employee.salary-slips.index');
            }
            return redirect()->route('login');
        }

        return $next($request);
    }
}