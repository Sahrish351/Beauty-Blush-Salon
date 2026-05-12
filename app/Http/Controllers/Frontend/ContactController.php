<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.contact');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        // Admin ko email bhejo
        try {
            Mail::send(
                'emails.contact-message',
                [
                    'clientName'    => $request->name,
                    'clientEmail'   => $request->email,
                    'clientSubject' => $request->subject ?? 'General Inquiry',
                    'clientMessage' => $request->message,
                ],
                function ($message) use ($request) {
                    $message->to('sahrish291103@gmail.com') // Admin email
                            ->replyTo($request->email, $request->name)
                            ->subject('New Message: ' . ($request->subject ?? 'Contact Form') . ' - Beauty Blush Salon');
                }
            );

            return redirect()->back()
                ->with('success', 'Your message has been sent! We will contact you soon.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Message could not be sent. Please try again!');
        }
    }
}