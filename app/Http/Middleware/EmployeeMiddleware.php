<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EmployeeMiddleware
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

        // Check if user is an employee (user_type = 1)
        if (auth()->user()->user_type != 1) {
            // If not an employee, redirect to appropriate dashboard
            if (auth()->user()->user_type == 2) {
                return redirect()->route('admin/dashboard');
            }
            return redirect()->route('login');
        }

        return $next($request);
    }
}