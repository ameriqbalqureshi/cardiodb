<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        // Rate limiting: 3 attempts per 10 minutes per IP
        $key = 'contact-form:' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'email' => "Too many messages sent. Please try again in " . ceil($seconds / 60) . " minutes."
            ])->withInput();
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:2000',
        ]);

        try {
            Mail::send('emails.contact', [
                'contactName' => $validated['name'],
                'contactEmail' => $validated['email'],
                'contactSubject' => $validated['subject'],
                'contactMessage' => $validated['message'],
            ], function ($mail) use ($validated) {
                $mail->to(config('mail.from.address'))
                    ->replyTo($validated['email'], $validated['name'])
                    ->subject('Contact Form: ' . $validated['subject']);
            });

            RateLimiter::hit($key, 600); // 10 minutes

            return back()->with('success', 'Thank you for your message! We will get back to you soon.');
        } catch (\Exception $e) {
            return back()->withErrors([
                'email' => 'Failed to send message. Please try again later.'
            ])->withInput();
        }
    }
}
