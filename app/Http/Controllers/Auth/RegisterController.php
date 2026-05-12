<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Show Register Form
    public function showForm()
    {
        // Agar already logged in hai to redirect karo
        if (session()->has('user_id')) {
            if (session('user_role') === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('client.dashboard');
        }
        return view('auth.register');
    }

    // Register Process
    public function register(Request $request)
    {
        // Validation
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required'      => 'Name is required!',
            'email.required'     => 'Email is required!',
            'email.unique'       => 'This email is already registered!',
            'phone.required'     => 'Phone number is required!',
            'password.required'  => 'Password is required!',
            'password.min'       => 'Password must be at least 8 characters!',
            'password.confirmed' => 'Passwords do not match!',
        ]);

        // User banao
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'role'     => 'client',
        ]);

        // Session set karo
        session([
            'user_id'    => $user->id,
            'user_name'  => $user->name,
            'user_email' => $user->email,
            'user_role'  => $user->role,
        ]);

        return redirect()->route('client.dashboard')
            ->with('success', 'Welcome to Beauty Blush Salon! Your account has been created.');
    }
}