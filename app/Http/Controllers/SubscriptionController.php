<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use Illuminate\Support\Facades\Validator;

class SubscriptionController extends Controller
{
    /**
     * Store a new subscription (email).
     * Returns JSON:
     *  - on success: { success: true, html: "<rendered-success-html>" }
     *  - on error:  { success: false, errors: [...] }
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:subscriptions,email',
            // phone is optional
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()->all(),
            ], 422);
        }

        $subscription = Subscription::create([
            'email' => $request->input('email'),
            'phone' => $request->input('phone', null),
        ]);

        // Render the success blade partial and return it so the JS can append
        $html = view('components.success', [
            'message' => 'Thanks! Your email has been received.',
        ])->render();

        return response()->json([
            'success' => true,
            'html' => $html,
        ]);
    }
}
