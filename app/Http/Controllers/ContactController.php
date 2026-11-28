<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'phone'   => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{6,30}$/'],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        $contactMessage = ContactMessage::create($data + ['ip_address' => $request->ip()]);

        // The message is already saved, so a mail failure should not fail the request.
        try {
            Mail::to(config('mail.admin_address'))->send(new ContactMessageReceived($contactMessage));
        } catch (\Throwable $e) {
            Log::error('Contact notification email failed', ['id' => $contactMessage->id, 'error' => $e->getMessage()]);
        }

        return response()->json([
            'message' => 'Thank you! Your message has been sent. We will get back to you soon.',
        ]);
    }
}
