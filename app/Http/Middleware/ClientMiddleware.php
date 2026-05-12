<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ClientMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('user_id')) {
            return redirect()->route('login')
                ->with('error', 'Please login first!');
        }

        if (session('user_role') !== 'client') {
            return redirect()->route('admin.dashboard')
                ->with('error', 'This page is for Clients only!');
        }

        return $next($request);
    }
}