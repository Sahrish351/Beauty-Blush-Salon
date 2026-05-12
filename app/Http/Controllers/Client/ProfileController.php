<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = User::findOrFail(session('user_id'));
        return view('client.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = User::findOrFail(session('user_id'));

        $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => 'nullable|string|max:20',
            'address'      => 'nullable|string|max:500',
            'photo'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'old_password' => 'nullable|string',
            'new_password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($request->filled('old_password')) {
            if (!Hash::check($request->old_password, $user->password)) {
                return redirect()->back()
                    ->with('error', 'Current password is incorrect!');
            }
            $user->password = Hash::make($request->new_password);
        }

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('profiles', 'public');
            $user->profile_photo = $photoPath;
            session(['user_photo' => $photoPath]);
        }

        $user->name    = $request->name;
        $user->phone   = $request->phone;
        $user->address = $request->address;
        $user->save();

        session(['user_name' => $user->name]);

        return redirect()->back()
            ->with('success', 'Profile updated successfully!');
    }
}