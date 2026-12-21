<?php

namespace App\Http\Controllers;

use App\Models\PasswordResetOtp;
use App\Models\PhoneVerification;
use App\Models\User;
use App\Services\BulkSmsBdService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required'],
        ], [], [
            'login' => 'মোবাইল নম্বর',
            'password' => 'পাসওয়ার্ড',
        ]);

        $field = str_contains($data['login'], '@') ? 'email' : 'phone';
        $remember = $request->boolean('remember');

        if (! Auth::guard('web')->attempt([$field => $data['login'], 'password' => $data['password']], $remember)) {
            return back()->withErrors([
                'login' => 'মোবাইল নম্বর অথবা পাসওয়ার্ড সঠিক নয়।',
            ])->onlyInput('login');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [], [
            'email' => 'ইমেইল',
            'password' => 'পাসওয়ার্ড',
        ]);

        if (! Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'ইমেইল অথবা পাসওয়ার্ড সঠিক নয়।',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function register(Request $request, BulkSmsBdService $sms): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^01[3-9]\d{8}$/', 'unique:users,phone'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [], [
            'name' => 'নাম',
            'email' => 'ইমেইল',
            'phone' => 'মোবাইল নম্বর',
            'password' => 'পাসওয়ার্ড',
        ]);

        $otp = (string) random_int(100000, 999999);

        PhoneVerification::updateOrCreate(
            ['phone' => $data['phone']],
            [
                'name' => $data['name'],
                'email' => $data['email'] ?? null,
                'password' => Hash::make($data['password']),
                'otp_code' => $otp,
                'attempts' => 0,
                'expires_at' => now()->addMinutes(5),
                'last_sent_at' => now(),
            ]
        );

        $sms->send($data['phone'], "আপনার ফয়সাল স্যার একাডেমি ভেরিফিকেশন কোড: {$otp} — এটি ৫ মিনিটের জন্য বৈধ।");

        $request->session()->put('otp_phone', $data['phone']);

        return redirect()->route('register.verify-otp');
    }

    public function showVerifyOtp(Request $request): View|RedirectResponse
    {
        $phone = $request->session()->get('otp_phone');

        if (! $phone || ! PhoneVerification::where('phone', $phone)->exists()) {
            return redirect()->route('register')->withErrors([
                'phone' => 'সেশনের মেয়াদ শেষ হয়ে গেছে, আবার রেজিস্ট্রেশন করুন।',
            ]);
        }

        return view('auth.verify-otp', [
            'title' => 'ওটিপি যাচাই করুন — ফয়সাল স্যার একাডেমি',
            'maskedPhone' => substr($phone, 0, 3).str_repeat('x', strlen($phone) - 5).substr($phone, -2),
        ]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $phone = $request->session()->get('otp_phone');

        if (! $phone) {
            return redirect()->route('register');
        }

        $request->validate([
            'otp_code' => ['required', 'string'],
        ], [], ['otp_code' => 'ওটিপি কোড']);

        $verification = PhoneVerification::where('phone', $phone)->first();

        if (! $verification) {
            return redirect()->route('register')->withErrors([
                'phone' => 'সেশনের মেয়াদ শেষ হয়ে গেছে, আবার রেজিস্ট্রেশন করুন।',
            ]);
        }

        if ($verification->attempts >= 5) {
            return back()->withErrors([
                'otp_code' => 'অনেকবার ভুল চেষ্টা করা হয়েছে। নতুন কোড পাঠাতে "আবার পাঠান" চাপুন।',
            ]);
        }

        if ($verification->isExpired()) {
            return back()->withErrors([
                'otp_code' => 'কোডের মেয়াদ শেষ হয়ে গেছে। নতুন কোড পাঠান।',
            ]);
        }

        if ($request->input('otp_code') !== $verification->otp_code) {
            $verification->increment('attempts');

            return back()->withErrors([
                'otp_code' => 'ভুল ওটিপি কোড।',
            ]);
        }

        $user = User::create([
            'name' => $verification->name,
            'email' => $verification->email,
            'phone' => $verification->phone,
            'password' => $verification->password,
            'phone_verified_at' => now(),
            'registration_number' => User::generateRegistrationNumber(),
        ]);

        $verification->delete();
        $request->session()->forget('otp_phone');

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', 'স্বাগতম! আপনার অ্যাকাউন্ট তৈরি হয়েছে।');
    }

    public function resendOtp(Request $request, BulkSmsBdService $sms): RedirectResponse
    {
        $phone = $request->session()->get('otp_phone');

        if (! $phone) {
            return redirect()->route('register');
        }

        $verification = PhoneVerification::where('phone', $phone)->first();

        if (! $verification) {
            return redirect()->route('register')->withErrors([
                'phone' => 'সেশনের মেয়াদ শেষ হয়ে গেছে, আবার রেজিস্ট্রেশন করুন।',
            ]);
        }

        if (! $verification->canResend()) {
            return back()->withErrors([
                'otp_code' => 'কিছুক্ষণ পর আবার চেষ্টা করুন।',
            ]);
        }

        $otp = (string) random_int(100000, 999999);

        $verification->update([
            'otp_code' => $otp,
            'attempts' => 0,
            'expires_at' => now()->addMinutes(5),
            'last_sent_at' => now(),
        ]);

        $sms->send($phone, "আপনার ফয়সাল স্যার একাডেমি ভেরিফিকেশন কোড: {$otp} — এটি ৫ মিনিটের জন্য বৈধ।");

        return back()->with('status', 'নতুন কোড পাঠানো হয়েছে।');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password', [
            'title' => 'পাসওয়ার্ড ভুলে গেছেন — ফয়সাল স্যার একাডেমি',
        ]);
    }

    public function sendResetOtp(Request $request, BulkSmsBdService $sms): RedirectResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'regex:/^01[3-9]\d{8}$/'],
        ], [], ['phone' => 'মোবাইল নম্বর']);

        if (! User::where('phone', $data['phone'])->exists()) {
            return back()->withErrors([
                'phone' => 'এই মোবাইল নম্বরে কোনো অ্যাকাউন্ট খুঁজে পাওয়া যায়নি।',
            ])->onlyInput('phone');
        }

        $otp = (string) random_int(100000, 999999);

        PasswordResetOtp::updateOrCreate(
            ['phone' => $data['phone']],
            [
                'otp_code' => $otp,
                'attempts' => 0,
                'expires_at' => now()->addMinutes(5),
                'last_sent_at' => now(),
            ]
        );

        $sms->send($data['phone'], "আপনার ফয়সাল স্যার একাডেমি পাসওয়ার্ড রিসেট কোড: {$otp} — এটি ৫ মিনিটের জন্য বৈধ।");

        $request->session()->put('reset_otp_phone', $data['phone']);

        return redirect()->route('password.reset.verify');
    }

    public function showResetPassword(Request $request): View|RedirectResponse
    {
        $phone = $request->session()->get('reset_otp_phone');

        if (! $phone || ! PasswordResetOtp::where('phone', $phone)->exists()) {
            return redirect()->route('password.forgot')->withErrors([
                'phone' => 'সেশনের মেয়াদ শেষ হয়ে গেছে, আবার চেষ্টা করুন।',
            ]);
        }

        return view('auth.reset-password', [
            'title' => 'নতুন পাসওয়ার্ড সেট করুন — ফয়সাল স্যার একাডেমি',
            'maskedPhone' => substr($phone, 0, 3).str_repeat('x', strlen($phone) - 5).substr($phone, -2),
        ]);
    }

    public function resendResetOtp(Request $request, BulkSmsBdService $sms): RedirectResponse
    {
        $phone = $request->session()->get('reset_otp_phone');

        if (! $phone) {
            return redirect()->route('password.forgot');
        }

        $verification = PasswordResetOtp::where('phone', $phone)->first();

        if (! $verification) {
            return redirect()->route('password.forgot')->withErrors([
                'phone' => 'সেশনের মেয়াদ শেষ হয়ে গেছে, আবার চেষ্টা করুন।',
            ]);
        }

        if (! $verification->canResend()) {
            return back()->withErrors([
                'otp_code' => 'কিছুক্ষণ পর আবার চেষ্টা করুন।',
            ]);
        }

        $otp = (string) random_int(100000, 999999);

        $verification->update([
            'otp_code' => $otp,
            'attempts' => 0,
            'expires_at' => now()->addMinutes(5),
            'last_sent_at' => now(),
        ]);

        $sms->send($phone, "আপনার ফয়সাল স্যার একাডেমি পাসওয়ার্ড রিসেট কোড: {$otp} — এটি ৫ মিনিটের জন্য বৈধ।");

        return back()->with('status', 'নতুন কোড পাঠানো হয়েছে।');
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $phone = $request->session()->get('reset_otp_phone');

        if (! $phone) {
            return redirect()->route('password.forgot');
        }

        $data = $request->validate([
            'otp_code' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [], ['otp_code' => 'ওটিপি কোড', 'password' => 'নতুন পাসওয়ার্ড']);

        $verification = PasswordResetOtp::where('phone', $phone)->first();

        if (! $verification) {
            return redirect()->route('password.forgot')->withErrors([
                'phone' => 'সেশনের মেয়াদ শেষ হয়ে গেছে, আবার চেষ্টা করুন।',
            ]);
        }

        if ($verification->attempts >= 5) {
            return back()->withErrors([
                'otp_code' => 'অনেকবার ভুল চেষ্টা করা হয়েছে। নতুন কোড পাঠাতে "আবার পাঠান" চাপুন।',
            ]);
        }

        if ($verification->isExpired()) {
            return back()->withErrors([
                'otp_code' => 'কোডের মেয়াদ শেষ হয়ে গেছে। নতুন কোড পাঠান।',
            ]);
        }

        if ($data['otp_code'] !== $verification->otp_code) {
            $verification->increment('attempts');

            return back()->withErrors([
                'otp_code' => 'ভুল ওটিপি কোড।',
            ]);
        }

        $user = User::where('phone', $phone)->first();

        if (! $user) {
            return redirect()->route('password.forgot')->withErrors([
                'phone' => 'এই মোবাইল নম্বরে কোনো অ্যাকাউন্ট খুঁজে পাওয়া যায়নি।',
            ]);
        }

        $user->update(['password' => Hash::make($data['password'])]);

        $verification->delete();
        $request->session()->forget('reset_otp_phone');

        return redirect()->route('login')->with('status', 'পাসওয়ার্ড পরিবর্তন করা হয়েছে। এখন লগইন করুন।');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function adminLogout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
