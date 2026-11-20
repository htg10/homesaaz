<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use App\Models\User;
use App\Services\OtpLoginService;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    /** Step 1: phone number -> OTP sent. */
    public function sendOtp(Request $request)
    {
        $request->validate(['phone' => 'required|string|max:20']);

        $phone = OtpLoginService::normalizePhone($request->input('phone'));
        [$ok, $message] = OtpLoginService::sendOtp($phone);

        if (!$ok) {
            return back()->withInput()->with('error', $message);
        }

        $request->session()->put('login_phone', $phone);

        return back()->with('success', $message);
    }

    /** Step 2: OTP -> login, one session per user. */
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:' . config('auth_otp.otp_length', 6)]);

        $phone = (string) $request->session()->get('login_phone', '');
        if ($phone === '') {
            return redirect()->route('login')->with('error', 'Please request an OTP first.');
        }

        [$user, $message] = OtpLoginService::verifyOtp($phone, (string) $request->input('otp'));

        if (!$user) {
            return back()->with('error', $message);
        }

        // Log in, rotate the session id (prevents session fixation) and kick out other sessions.
        Auth::login($user);
        $request->session()->regenerate();
        OtpLoginService::enforceSingleSession($user, $request->session()->getId());
        OtpLoginService::revokeApiTokens($user);
        $request->session()->forget('login_phone');

        return redirect()->route('dashboard');
    }

    /** Clear OTP session and go back to phone entry. */
    public function clearOtp(Request $request)
    {
        $request->session()->forget('login_phone');
        return redirect()->route('login')->with('info', 'Enter your mobile number again.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'You have been logged out.');
    }
}