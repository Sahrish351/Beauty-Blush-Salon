<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    // Step 1 - Form dikhao
    public function showForm()
    {
        return view('auth.forgot-password');
    }

    // Step 2 - Email check karo aur link bhejo
    public function sendLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email is required!',
            'email.email'    => 'Please enter valid email!',
            'email.exists'   => 'No account found with this email!',
        ]);

        // Token banao
        $token = Str::random(64);

        // Purana token delete karo
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        // Naya token save karo
        DB::table('password_reset_tokens')->insert([
            'email'      => $request->email,
            'token'      => Hash::make($token),
            'created_at' => Carbon::now(),
        ]);

        // Reset link
        $resetLink = route('password.reset', ['token' => $token])
                     . '?email=' . urlencode($request->email);

        $userEmail = $request->email;

        // Email bhejo - Booking wala method use karo
        try {
            Mail::send(
                'emails.password-reset',
                ['resetLink' => $resetLink, 'email' => $userEmail],
                function ($message) use ($userEmail) {
                    $message->to($userEmail)
                            ->subject('Reset Your Password - Beauty Blush Salon');
                }
            );

            return redirect()->back()
                ->with('success', 'Password reset link sent to your email! Check inbox.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }

    // Step 3 - Reset form dikhao
    public function showResetForm(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    // Step 4 - Password update karo
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'                 => 'required|email|exists:users,email',
            'password'              => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
            'token'                 => 'required',
        ], [
            'email.exists'         => 'No account found!',
            'password.min'         => 'Password must be 8 characters!',
            'password.confirmed'   => 'Passwords do not match!',
        ]);

        // Token check karo
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$resetRecord) {
            return redirect()->back()
                ->with('error', 'Invalid or expired reset link!');
        }

        // Token verify karo
        if (!Hash::check($request->token, $resetRecord->token)) {
            return redirect()->back()
                ->with('error', 'Invalid reset token!');
        }

        // 60 minute expire check
        if (Carbon::parse($resetRecord->created_at)
                  ->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->delete();
            return redirect()->route('password.forgot')
                ->with('error', 'Link expired! Please request a new one.');
        }

        // Password update karo
        User::where('email', $request->email)
            ->update(['password' => Hash::make($request->password)]);

        // Token delete karo
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        return redirect()->route('login')
            ->with('success', 'Password reset successfully! Login now.');
    }
}