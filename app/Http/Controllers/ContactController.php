<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Contact;

class ContactController extends Controller
{
    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'message' => 'required|string|max:1000',
        ]);

        // ✅ Save to Database
        Contact::create($validated);

        // ✅ Send Email (optional)
        Mail::raw("Name: {$validated['name']}\nEmail: {$validated['email']}\n\nMessage:\n{$validated['message']}", function ($message) use ($validated) {
            $message->to('younisofficial2566@gmail.com') // Change this to your email
                    ->subject('New Contact Message');
        });

        return back()->with('success', 'Your message has been sent successfully!');
    }
}
