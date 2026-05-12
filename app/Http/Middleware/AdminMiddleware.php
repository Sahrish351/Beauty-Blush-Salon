<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('user_id')) {
            return redirect()->route('login')
                ->with('error', 'Please login first!');
        }

        if (session('user_role') !== 'admin') {
            return redirect()->route('client.dashboard')
                ->with('error', 'You are not authorized as Admin!');
        }

        return $next($request);
    }
}