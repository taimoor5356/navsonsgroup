<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ]);

        $subscriber = Subscriber::firstOrCreate(
            ['email' => strtolower(trim($data['email']))],
            ['ip_address' => $request->ip()]
        );

        return response()->json([
            'message' => $subscriber->wasRecentlyCreated
                ? 'Thanks for subscribing! Stay tuned.'
                : 'You are already subscribed. Thank you!',
        ]);
    }
}
