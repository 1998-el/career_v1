<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\EmailVerificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RegisterStep2Controller extends Controller
{
    protected $emailVerificationService;

    public function __construct(EmailVerificationService $emailVerificationService)
    {
        $this->emailVerificationService = $emailVerificationService;
    }

    /**
     * Verify email with OTP code
     */
    public function verifyEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'code' => 'required|string|size:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $email = $request->email;
        $code = $request->code;

        // Check if user exists
        $user = \App\Models\User::where('email', $email)->first();
        if (!$user) {
            return response()->json([
                'message' => 'User not found',
                'error' => 'No user found with this email address'
            ], 404);
        }

        // Check if user is already verified
        if ($user->email_verified) {
            // Log the user in automatically if not already logged in
            if (!\Illuminate\Support\Facades\Auth::check()) {
                \Illuminate\Support\Facades\Auth::login($user);
            }

            return response()->json([
                'message' => 'Email already verified. You can now complete your profile.',
                'next_step' => 'profile_completion',
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'registration_step' => $user->registration_step,
                ]
            ], 200);
        }

        // Verify the code
        $isValid = $this->emailVerificationService->verifyCode($email, $code);

        if (!$isValid) {
            return response()->json([
                'message' => 'Invalid or expired verification code',
                'error' => 'The provided code is either invalid or has expired'
            ], 400);
        }

        // Update user status and log them in automatically
        $user->update(['registration_step' => 'step3']);
        \Illuminate\Support\Facades\Auth::login($user);

        return response()->json([
            'message' => 'Email verified successfully. You can now complete your profile.',
            'next_step' => 'profile_completion',
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'registration_step' => $user->registration_step,
            ]
        ], 200);
    }

    /**
     * Resend verification code
     */
    public function resendCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        // Generate and send new verification code
        $this->emailVerificationService->generateAndSendCode($user);

        return response()->json([
            'message' => 'Verification code resent successfully. Please check your email.',
        ], 200);
    }
}
