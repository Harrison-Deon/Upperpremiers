<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AiInquiry;
use Illuminate\Support\Facades\Validator;

class AiInquiryController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->only([
            'needs_help',
            'service',
            'contact_method',
            'contact_value',
            'user_note',
            'user_message'
        ]);

        // Normalize needs_help
        $needsHelp = filter_var($data['needs_help'] ?? true, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if ($needsHelp === null) {
            $needsHelp = true;
        }

        $rules = [
            'needs_help' => 'nullable|boolean',
        ];

        if ($needsHelp) {
            $rules['service'] = 'required|string|max:255';
            $rules['contact_method'] = 'required|in:email,phone';
            $rules['contact_value'] = 'required|string|max:255';
        }

        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            return response()->json([
                'success'=>false,
                'message'=>'Validation failed.',
                'errors'=>$validator->errors()
            ], 422);
        }

        // Server side contact validation
        if (!empty($data['contact_method']) && $data['contact_method'] === 'email' && !filter_var($data['contact_value'], FILTER_VALIDATE_EMAIL)) {
            return response()->json(['success'=>false,'message'=>'Invalid email format'], 422);
        }
        if (!empty($data['contact_method']) && $data['contact_method'] === 'phone') {
            $digits = preg_replace('/\D+/','',$data['contact_value'] ?? '');
            if (strlen($digits) < 7 || strlen($digits) > 15) {
                return response()->json(['success'=>false,'message'=>'Invalid phone number'], 422);
            }
        }

        $inquiry = AiInquiry::create([
            'needs_help' => $needsHelp,
            'service' => $data['service'] ?? null,
            'contact_method' => $data['contact_method'] ?? null,
            'contact_value' => $data['contact_value'] ?? null,
            'user_note' => $data['user_note'] ?? null,
            'user_message' => $data['user_message'] ?? null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
            'status' => 'new',
        ]);

        // TODO: dispatch notifications (email/SMS) to your team here

        return response()->json(['success' => true, 'id' => $inquiry->id]);
    }
}
