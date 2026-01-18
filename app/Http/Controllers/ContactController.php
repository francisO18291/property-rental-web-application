<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessageReceived;
use App\Mail\ContactMessageReply;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Store message in database
        $contactMessage = ContactMessage::create($validated);

        // Send email notification to admin (optional)
        try {
            $adminEmail = env('ADMIN_EMAIL', 'admin@example.com');
            Mail::to($adminEmail)->send(new ContactMessageReceived($contactMessage));
            
            \Log::info('Contact message email sent', [
                'to' => $adminEmail,
                'message_id' => $contactMessage->id
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to send contact email', [
                'error' => $e->getMessage(),
                'message_id' => $contactMessage->id
            ]);
            // Don't fail the request if email fails
        }


        return back()->with('success', 'Thank you for contacting us! We will get back to you soon.');
    }
}