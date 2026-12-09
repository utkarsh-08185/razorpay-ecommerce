<?php

namespace App\Http\Controllers;

use App\Models\PendingRegistration;
use App\Models\User;
use App\Services\CartService;
use App\Services\OtpService;
use App\Services\PhoneService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    protected CartService $cartService;
    protected PhoneService $phoneService;
    protected OtpService $otpService;

    public function __construct(
        CartService $cartService,
        PhoneService $phoneService,
        OtpService $otpService
    ) {
        $this->cartService = $cartService;
        $this->phoneService = $phoneService;
        $this->otpService = $otpService;
    }

    public function showLogin()
    {
        if (Auth::check()) {
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('home');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['sometimes', 'string'],
            'identifier' => ['sometimes', 'string'],
            'password' => ['required', 'string'],
        ]);

        $rawIdentifier = trim((string) ($request->input('email') ?? $request->input('identifier')));
        if (empty($rawIdentifier)) {
            throw ValidationException::withMessages([
                'email' => ['Please enter your registered email address or mobile number.'],
            ]);
        }

        $throttleKey = strtolower($rawIdentifier) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => ["Too many login attempts. Please try again in {$seconds} seconds."],
            ]);
        }

        $isEmail = str_contains($rawIdentifier, '@');
        $user = null;

        if ($isEmail) {
            $user = User::where('email', strtolower($rawIdentifier))->first();
        } else {
            $normalizedPhone = $this->phoneService->normalize($rawIdentifier);
            if ($normalizedPhone) {
                $user = User::where('phone_normalized', $normalizedPhone)
                    ->orWhere('phone', $rawIdentifier)
                    ->first();
            }
        }

        // 1. Verify credentials (ID + Password match)
        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => ['The provided credentials do not match our records.'],
            ]);
        }

        // 2. Account active check
        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Your NexaGlam account has been deactivated. Please contact concierge support.'],
            ]);
        }

        RateLimiter::clear($throttleKey);

        // 3. ADMIN: Bypass ALL OTP verification and reroute directly to the Admin Dashboard
        if ($user->isAdmin()) {
            $remember = $request->boolean('remember');
            Auth::login($user, $remember);
            $request->session()->regenerate();
            $this->cartService->mergeGuestCart($user->id);

            $intended = session()->pull('url.intended');
            if ($intended && str_contains($intended, '/admin')) {
                return redirect()->to($intended)
                    ->with('success', 'Welcome, Administrator ' . $user->name . '.');
            }

            return redirect()->route('admin.dashboard')
                ->with('success', 'Welcome, Administrator ' . $user->name . '.');
        }

        // 4. Regular Customer: Dispatch 6-digit login OTP to user's registered email (Email OTP only)
        $result = $this->otpService->createAndSendEmailOtp(
            $user->email,
            'login_email',
            null,
            $user
        );

        if (! $result['success']) {
            return back()->with('error', $result['message'])->withInput($request->only('email', 'identifier'));
        }

        // Store pending login 2FA state
        $request->session()->put('login_2fa_user_id', $user->id);
        $request->session()->put('login_2fa_remember', $request->boolean('remember'));

        // Legacy compatibility keys
        $request->session()->put('login_otp_user_id', $user->id);
        $request->session()->put('login_otp_channel', 'email');
        $request->session()->put('login_otp_destination', $user->email);
        $request->session()->put('login_otp_remember', $request->boolean('remember'));

        return redirect()->route('login.verify.email')
            ->with('success', 'Credentials verified. Please enter the 6-digit security code sent to ' . $this->phoneService->maskEmail($user->email));
    }

    public function showRegister()
    {
        if (Auth::check()) {
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('home');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:25'],
            'password' => ['required', 'string', 'confirmed', 'min:8'],
            'age' => ['nullable', 'integer', 'min:16', 'max:110'],
            'date_of_birth' => ['nullable', 'date'],
        ], [
            'email.unique' => 'This email is already registered. Please log in.',
            'phone.required' => 'Enter a valid mobile number with country code.',
        ]);

        $normalizedPhone = $this->phoneService->normalize($request->phone);
        if (! $normalizedPhone || ! $this->phoneService->isValid($normalizedPhone)) {
            throw ValidationException::withMessages([
                'phone' => ['Enter a valid mobile number with country code.'],
            ]);
        }

        // Check if normalized mobile is already registered by another account
        $phoneExists = User::where('phone_normalized', $normalizedPhone)
            ->orWhere('phone', $request->phone)
            ->exists();

        if ($phoneExists) {
            throw ValidationException::withMessages([
                'phone' => ['This mobile number is already registered. Please log in.'],
            ]);
        }

        $emailNormalized = strtolower(trim($request->email));

        // Purge any stale pending registrations with this email or phone
        PendingRegistration::where('email', $emailNormalized)
            ->orWhere('phone_normalized', $normalizedPhone)
            ->delete();

        // Create secure Pending Registration record (no plaintext passwords, no unverified access)
        $pending = PendingRegistration::create([
            'token' => (string) Str::uuid(),
            'name' => trim($request->name),
            'email' => $emailNormalized,
            'phone' => trim($request->phone),
            'phone_normalized' => $normalizedPhone,
            'password_hash' => Hash::make($request->password),
            'age' => $request->age,
            'date_of_birth' => $request->date_of_birth,
            'expires_at' => now()->addHour(),
        ]);

        // Retain pending registration token in session for multi-step verification flow
        $request->session()->put('pending_registration_token', $pending->token);

        // Step 3: Dispatch initial Email OTP
        $sendResult = $this->otpService->createAndSendEmailOtp(
            $pending->email,
            'registration_email',
            $pending
        );

        $flashMessage = 'We have sent a verification code to your email. Please verify to continue.';
        if (! $sendResult['success']) {
            $flashMessage = 'Registration initiated. ' . $sendResult['message'];
        }

        return redirect()->route('verification.email')->with('info', $flashMessage);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'You have been successfully logged out.');
    }
}
