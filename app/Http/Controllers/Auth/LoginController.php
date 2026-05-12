<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // Show Login Form
    public function showForm()
    {
        // Agar already logged in hai to redirect karo
        if (session()->has('user_id')) {
            if (session('user_role') === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('client.dashboard');
        }
        return view('auth.login');
    }

    // Login Process
    public function login(Request $request)
    {
        // Validation
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Email is required!',
            'email.email'       => 'Please enter a valid email!',
            'password.required' => 'Password is required!',
        ]);

        // User find karo
        $user = User::where('email', $request->email)->first();

        // Check karo user exist karta hai aur password sahi hai
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid email or password!')->withInput();
        }

        // Session set karo
        session([
            'user_id'    => $user->id,
            'user_name'  => $user->name,
            'user_email' => $user->email,
            'user_role'  => $user->role,
            'user_photo' => $user->profile_photo,
        ]);

        // Role ke hisab se redirect karo
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Welcome back, ' . $user->name . '!');
        }

        return redirect()->route('client.dashboard')
            ->with('success', 'Welcome back, ' . $user->name . '!');
    }

    // Logout
    public function logout(Request $request)
    {
        session()->flush();
        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully!');
    }
}