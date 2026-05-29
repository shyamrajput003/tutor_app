<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\UserLeadSubmittedMail;
use App\Models\UserLead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class LeadController extends Controller
{
    public function captcha()
    {
        return response()->json([
            'captcha' => generate_lead_captcha(),
        ]);
    }

    public function captchaImage(Request $request)
    {
        $code = session('lead_captcha_answer');
        $storedKey = session('lead_captcha_key');
        $requestKey = (string) $request->query('key', '');

        if (!$code || !$storedKey || $requestKey === '' || !hash_equals($storedKey, $requestKey)) {
            abort(404);
        }

        return response(render_lead_captcha_image($code))
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:user_leads,email',
            'phone' => 'required|string|max:20',
            'user_type' => 'required|in:student,teacher,parent,staff,school/institute',
            'captcha_answer' => 'required',
            'captcha_key' => 'required|string',
            // Optional fields - no validation required
            'city' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:500',
            'message' => 'nullable|string',
        ], [
            'email.unique' => 'This email has already been registered!',
            'captcha_answer.required' => 'Please enter the captcha code.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
                'captcha' => generate_lead_captcha(),
            ], 422);
        }

        if (!validate_lead_captcha($request->input('captcha_answer'), $request->input('captcha_key'))) {
            return response()->json([
                'success' => false,
                'errors' => [
                    'captcha_answer' => ['Incorrect captcha code. Please try again.'],
                ],
                'captcha' => generate_lead_captcha(),
            ], 422);
        }

        try {
            $lead = UserLead::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'user_type' => $request->user_type,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'is_subscribed' => true,
                'city' => $request->city ?? null, 
                'subject' => $request->subject ?? null,
                'message' => $request->message ?? null,
            ]);

            try {
                $adminAddress = env('LEAD_ADMIN_EMAIL', 'Info@etutorwale.com');
                Mail::to($adminAddress)->send(new UserLeadSubmittedMail($lead));
            } catch (\Throwable $mailException) {
                Log::warning('Lead admin notification email failed', [
                    'message' => $mailException->getMessage(),
                    'lead_id' => $lead->id,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Thank you for your interest! We will get back to you soon.',
                'data' => $lead
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkStatus(Request $request)
    {
        $exists = UserLead::where('email', $request->email)->exists();
        return response()->json(['exists' => $exists]);
    }
}