<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\OtpLoginService;

class AuthController extends Controller
{
    /**
     * Step 1: send OTP to mobile number.
     * POST /auth/otp/send  { "phone": "9876543210" }
     */
    public function sendOtp(Request $request)
    {
        $request->validate(['phone' => 'required|string|max:20']);

        $phone = OtpLoginService::normalizePhone($request->input('phone'));
        [$ok, $message] = OtpLoginService::sendOtp($phone);

        return response()->json(['success' => $ok, 'message' => $message], $ok ? 200 : 422);
    }

    /**
     * Step 2: verify OTP, return Bearer token. Older tokens of this user are revoked,
     * so only one login is active at a time.
     * POST /auth/otp/verify  { "phone": "9876543210", "otp": "123456" }
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:20',
            'otp'   => 'required|digits:' . config('auth_otp.otp_length', 6),
        ]);

        $phone = OtpLoginService::normalizePhone($request->input('phone'));
        [$user, $message] = OtpLoginService::verifyOtp($phone, (string) $request->input('otp'));

        if (!$user) {
            return response()->json(['success' => false, 'message' => $message], 401);
        }

        // Only this device stays logged in: kill web sessions and older tokens.
        OtpLoginService::enforceSingleSession($user);
        OtpLoginService::revokeApiTokens($user);
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'token'   => $token,
            'user'    => [
                'id'        => $user->ID,
                'firstname' => $user->FirstName,
                'lastname'  => $user->LastName ?? null,
                'email'     => $user->EmailID ?? null,
                'role'      => $user->user_role ?? null,
            ],
        ]);
    }

    /**
     * API Logout - Revoke current token
     */
    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Logged out successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Logout failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get current user (password hidden)
     */
    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data'    => $user->makeHidden(['Pwd', 'password', 'remember_token']),
        ], 200);
    }

    /**
     * Clear the OTP login phone from session.
     * Allows user to enter a different phone number during OTP flow.
     * POST /auth/otp/clear
     */
    public function clearOtp(Request $request)
    {
        $request->session()->forget('login_phone');

        return response()->json([
            'success' => true,
            'message' => 'Phone number cleared. Enter your mobile number again.'
        ], 200);
    }
}