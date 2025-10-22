<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use Illuminate\Support\Facades\Validator;

class SubscriptionControllerp extends Controller
{
    public function storePhone(Request $request)
    {
        // If user is logged in, prefer their email
        $email = $request->user() ? $request->user()->email : $request->input('email');

        $data = [
            'email' => $email,
            'phone' => $request->input('phone'),
        ];

        $rules = [
            'email' => ['required','email'],
            'phone' => ['nullable','string','min:7'],
        ];

        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Find existing subscription by email or create it.
        $subscription = Subscription::firstOrCreate(
            ['email' => $email],
            ['phone' => $data['phone'] ?? null]
        );

        // Always update phone if provided (so phone can be added or changed)
        if (!empty($data['phone'])) {
            $subscription->phone = $data['phone'];
            $subscription->save();
        }

        return response()->json([
            'message' => 'Thanks — we saved your number! You’ll receive personalized discounts soon.',
            'subscription' => [
                'id' => $subscription->id,
                'email' => $subscription->email,
                'phone' => $subscription->phone,
            ],
        ]);
    }
}
