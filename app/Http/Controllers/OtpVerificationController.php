<?php

namespace App\Http\Controllers;

use App\Models\OtpChallenge;
use App\Models\PendingRegistration;
use App\Models\User;
use App\Services\CartService;
use App\Services\OtpService;
use App\Services\PhoneService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class OtpVerificationController extends Controller
{
    protected OtpService $otpService;
    protected PhoneService $phoneService;
    protected CartService $cartService;

    public function __construct(
        OtpService $otpService,
        PhoneService $phoneService,
        CartService $cartService
    ) {
        $this->otpService = $otpService;
        $this->phoneService = $phoneService;
        $this->cartService = $cartService;
    }

    /*
    |--------------------------------------------------------------------------
    | Pending Registration: Email Verification (Step 1)
    |--------------------------------------------------------------------------
    */

    public function showEmailVerification(Request $request)
    {
        $pending = $this->getPendingRegistration($request);
        if (! $pending) {
            return redirect()->route('register')
                ->with('warning', 'Registration session expired. Please register again.');
        }

        if ($pending->hasVerifiedEmail()) {
            return redirect()->route('verification.mobile');
        }

        $maskedEmail = $this->phoneService->maskEmail($pending->email);
        $cooldown = $this->otpService->checkCooldown($pending->email, 'registration_email');

        return view('auth.verify-email-otp', [
            'pending' => $pending,
            'maskedEmail' => $maskedEmail,
            'cooldownSeconds' => $cooldown['retry_after_seconds'],
            'ttlSeconds' => config('otp.ttl_minutes', 5) * 60,
        ]);
    }

    public function verifyEmail(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'regex:/^\d{6}$/'],
        ], [
            'code.required' => 'Enter the six-digit code.',
            'code.regex' => 'The verification code must be exactly six numeric digits.',
        ]);

        $pending = $this->getPendingRegistration($request);
        if (! $pending) {
            return redirect()->route('register')
                ->with('error', 'Registration session expired. Please register again.');
        }

        $result = $this->otpService->verifyOtp($pending->email, 'registration_email', $request->code);

        if (! $result['success']) {
            return back()->withErrors(['code' => $result['message']])->withInput();
        }

        // Mark email as verified on pending registration
        $pending->update(['email_verified_at' => now()]);

        // Phone OTP verification removed: Complete registration immediately upon email verification
        return $this->completeRegistration($request, $pending);
    }

    public function resendEmailOtp(Request $request)
    {
        $pending = $this->getPendingRegistration($request);
        if (! $pending) {
            return redirect()->route('register')->with('error', 'Registration session expired.');
        }

        $result = $this->otpService->createAndSendEmailOtp(
            $pending->email,
            'registration_email',
            $pending
        );

        if (! $result['success']) {
            return back()->with('error', $result['message']);
        }

        return back()->with('success', 'A fresh verification code has been sent to your email.');
    }

    /*
    |--------------------------------------------------------------------------
    | Complete Registration Transaction (Email Verified)
    |--------------------------------------------------------------------------
    */

    protected function completeRegistration(Request $request, PendingRegistration $pending)
    {
        // Enforce email is verified
        if (! $pending->hasVerifiedEmail()) {
            return redirect()->route('verification.email')
                ->with('error', 'Email verification is required.');
        }

        $user = DB::transaction(function () use ($pending) {
            $user = User::create([
                'name' => $pending->name,
                'email' => $pending->email,
                'password' => $pending->password_hash,
                'role' => 'customer',
                'age' => $pending->age,
                'date_of_birth' => $pending->date_of_birth,
                'phone' => $pending->phone,
                'phone_normalized' => $pending->phone_normalized,
                'is_active' => true,
            ]);

            // Set timestamps explicitly to avoid mass assignment exposure
            $user->email_verified_at = $pending->email_verified_at;
            $user->phone_verified_at = $pending->phone_verified_at;
            $user->save();

            // Bind challenges to the created user for audit history
            OtpChallenge::where('pending_registration_id', $pending->id)
                ->update(['user_id' => $user->id]);

            return $user;
        });

        // Clean session
        $request->session()->forget('pending_registration_token');

        // Log in user and regenerate session
        Auth::login($user);
        $request->session()->regenerate();

        // Merge guest bag
        $this->cartService->mergeGuestCart($user->id);

        return redirect()->intended(route('home'))
            ->with('success', 'Account fully verified! Welcome to NexaGlam, ' . $user->name . '.');
    }

    /*
    |--------------------------------------------------------------------------
    | Login Multi-Step OTP Verification (Dual-Channel: Step 1 Email -> Step 2 Mobile)
    |--------------------------------------------------------------------------
    */

    public function showLoginVerifyEmail(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        $userId = $request->session()->get('login_2fa_user_id') ?? $request->session()->get('login_otp_user_id');
        if (! $userId) {
            return redirect()->route('login')->with('warning', 'Please sign in to initiate identity verification.');
        }

        if ($request->session()->get('login_2fa_email_verified')) {
            return redirect()->route('login.verify.mobile');
        }

        $user = User::find($userId);
        if (! $user || ! $user->is_active) {
            $request->session()->forget(['login_2fa_user_id', 'login_2fa_email_verified', 'login_2fa_mobile_verified', 'login_2fa_remember', 'login_otp_user_id']);
            return redirect()->route('login')->with('error', 'Account is unavailable or deactivated.');
        }

        $maskedEmail = $this->phoneService->maskEmail($user->email);
        $cooldown = $this->otpService->checkCooldown($user->email, 'login_email');

        return view('auth.login-verify-email', [
            'user' => $user,
            'maskedEmail' => $maskedEmail,
            'cooldownSeconds' => $cooldown['retry_after_seconds'],
            'ttlSeconds' => config('otp.ttl_minutes', 5) * 60,
        ]);
    }

    public function submitLoginVerifyEmail(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'regex:/^\d{6}$/'],
        ], [
            'code.required' => 'Enter the six-digit code.',
            'code.regex' => 'The verification code must be exactly six numeric digits.',
        ]);

        $userId = $request->session()->get('login_2fa_user_id') ?? $request->session()->get('login_otp_user_id');
        if (! $userId) {
            return redirect()->route('login')->with('error', 'Session expired. Please sign in again.');
        }

        $user = User::find($userId);
        if (! $user || ! $user->is_active) {
            return redirect()->route('login')->with('error', 'Account is deactivated.');
        }

        $result = $this->otpService->verifyOtp($user->email, 'login_email', $request->code);
        if (! $result['success']) {
            return back()->withErrors(['code' => $result['message']])->withInput();
        }

        // Email successfully verified! Phone OTP removed for all users.
        if (! $user->hasVerifiedEmail()) {
            $user->email_verified_at = now();
            $user->save();
        }

        $remember = (bool) $request->session()->get('login_2fa_remember', false);

        // Clean login 2FA session variables
        $request->session()->forget([
            'login_2fa_user_id',
            'login_2fa_email_verified',
            'login_2fa_mobile_verified',
            'login_2fa_remember',
            'login_otp_user_id',
            'login_otp_channel',
            'login_otp_destination',
            'login_otp_remember',
        ]);

        // Authenticate user & regenerate session
        Auth::login($user, $remember);
        $request->session()->regenerate();

        // Merge cart
        $this->cartService->mergeGuestCart($user->id);

        if ($user->isAdmin()) {
            $intended = session()->pull('url.intended');
            if ($intended && str_contains($intended, '/admin')) {
                return redirect()->to($intended);
            }
            return redirect()->route('admin.dashboard');
        }

        return redirect()->intended(route('home'))
            ->with('success', 'Welcome back, ' . $user->name . '! Your sign-in was securely verified.');
    }

    public function resendLoginEmailOtp(Request $request)
    {
        $userId = $request->session()->get('login_2fa_user_id') ?? $request->session()->get('login_otp_user_id');
        if (! $userId) {
            return redirect()->route('login')->with('error', 'Session expired. Please sign in again.');
        }

        $user = User::find($userId);
        if (! $user) {
            return redirect()->route('login')->with('error', 'User not found.');
        }

        $result = $this->otpService->createAndSendEmailOtp($user->email, 'login_email', null, $user);
        if (! $result['success']) {
            return back()->with('error', $result['message']);
        }

        return back()->with('success', 'A new verification code has been dispatched to your email.');
    }

    public function showLoginVerifyMobile(Request $request)
    {
        return redirect()->route('home');
    }

    public function submitLoginVerifyMobile(Request $request)
    {
        return redirect()->route('home');
    }

    public function resendLoginMobileOtp(Request $request)
    {
        return redirect()->route('home');
    }

    public function showEnrollMobile(Request $request)
    {
        return redirect()->route('home');
    }

    public function submitEnrollMobile(Request $request)
    {
        return redirect()->route('home');
    }

    /*
    |--------------------------------------------------------------------------
    | Backward Compatibility Routes / Legacy Redirection Handlers
    |--------------------------------------------------------------------------
    */

    public function showOtpLogin()
    {
        return redirect()->route('login')
            ->with('info', 'Dual-channel authentication is now required on the unified sign-in portal.');
    }

    public function sendLoginOtp(Request $request)
    {
        return redirect()->route('login');
    }

    public function showVerifyLoginOtp(Request $request)
    {
        if ($request->session()->get('login_2fa_email_verified')) {
            return redirect()->route('login.verify.mobile');
        }
        return redirect()->route('login.verify.email');
    }

    public function verifyLoginOtp(Request $request)
    {
        if (! $request->session()->get('login_2fa_email_verified')) {
            return $this->submitLoginVerifyEmail($request);
        }
        return $this->submitLoginVerifyMobile($request);
    }

    public function resendLoginOtp(Request $request)
    {
        if (! $request->session()->get('login_2fa_email_verified')) {
            return $this->resendLoginEmailOtp($request);
        }
        return $this->resendLoginMobileOtp($request);
    }

    /*
    |--------------------------------------------------------------------------
    | Authenticated User Notice & Completion Flows (For Users Missing 1 Channel)
    |--------------------------------------------------------------------------
    */

    public function showUserEmailNotice()
    {
        $user = Auth::user();
        if ($user->hasVerifiedEmail()) {
            return redirect()->route('home');
        }

        $cooldown = $this->otpService->checkCooldown($user->email, 'verify_user_email');

        return view('auth.user-verify-email', [
            'user' => $user,
            'maskedEmail' => $this->phoneService->maskEmail($user->email),
            'cooldownSeconds' => $cooldown['retry_after_seconds'],
            'ttlSeconds' => config('otp.ttl_minutes', 5) * 60,
        ]);
    }

    public function sendUserEmailOtp()
    {
        $user = Auth::user();
        $result = $this->otpService->createAndSendEmailOtp($user->email, 'verify_user_email', null, $user);

        if (! $result['success']) {
            return back()->with('error', $result['message']);
        }

        return back()->with('success', 'A verification code has been sent to your email.');
    }

    public function verifyUserEmail(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'regex:/^\d{6}$/'],
        ]);

        $user = Auth::user();
        $result = $this->otpService->verifyOtp($user->email, 'verify_user_email', $request->code);

        if (! $result['success']) {
            return back()->withErrors(['code' => $result['message']])->withInput();
        }

        $user->email_verified_at = now();
        $user->save();

        if (! $user->hasVerifiedPhone()) {
            return redirect()->route('user.verify.phone.notice')
                ->with('success', 'Email verified! Please now verify your mobile number.');
        }

        return redirect()->route('home')->with('success', 'All contact methods verified successfully!');
    }

    public function showUserPhoneNotice()
    {
        $user = Auth::user();
        if ($user->hasVerifiedPhone()) {
            return redirect()->route('home');
        }

        $cooldown = $this->otpService->checkCooldown($user->phone_normalized ?? $user->phone, 'verify_user_phone');

        return view('auth.user-verify-phone', [
            'user' => $user,
            'maskedPhone' => $this->phoneService->mask($user->phone_normalized ?? $user->phone),
            'cooldownSeconds' => $cooldown['retry_after_seconds'],
            'ttlSeconds' => config('otp.ttl_minutes', 5) * 60,
        ]);
    }

    public function sendUserPhoneOtp()
    {
        $user = Auth::user();
        $phone = $user->phone_normalized ?? $this->phoneService->normalize($user->phone);

        if (! $phone) {
            return back()->with('error', 'Please update your phone number in profile settings first.');
        }

        $result = $this->otpService->createAndSendSmsOtp($phone, 'verify_user_phone', null, $user);

        if (! $result['success']) {
            return back()->with('error', $result['message']);
        }

        return back()->with('success', 'A verification SMS has been sent to your mobile.');
    }

    public function verifyUserPhone(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'regex:/^\d{6}$/'],
        ]);

        $user = Auth::user();
        $phone = $user->phone_normalized ?? $this->phoneService->normalize($user->phone);

        $result = $this->otpService->verifyOtp($phone, 'verify_user_phone', $request->code);

        if (! $result['success']) {
            return back()->withErrors(['code' => $result['message']])->withInput();
        }

        $user->phone_verified_at = now();
        $user->save();

        return redirect()->route('home')->with('success', 'Mobile number verified successfully!');
    }

    /*
    |--------------------------------------------------------------------------
    | Helper
    |--------------------------------------------------------------------------
    */

    protected function getPendingRegistration(Request $request): ?PendingRegistration
    {
        $token = $request->session()->get('pending_registration_token');
        if (! $token) {
            return null;
        }

        $pending = PendingRegistration::where('token', $token)->first();
        if (! $pending || $pending->isExpired()) {
            $request->session()->forget('pending_registration_token');
            return null;
        }

        return $pending;
    }
}
