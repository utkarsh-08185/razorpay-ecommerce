<?php

namespace App\Services;

use App\Mail\OtpVerificationMail;
use App\Models\OtpChallenge;
use App\Models\PendingRegistration;
use App\Models\User;
use App\Services\Sms\SmsProviderInterface;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class OtpService
{
    protected SmsProviderInterface $smsProvider;
    protected PhoneService $phoneService;

    public function __construct(SmsProviderInterface $smsProvider, PhoneService $phoneService)
    {
        $this->smsProvider = $smsProvider;
        $this->phoneService = $phoneService;
    }

    /**
     * Compute a cryptographically secure keyed HMAC-SHA256 for a 6-digit OTP.
     * Prevents offline brute-force cracking if the database is exposed.
     */
    public function hashOtp(string $otp): string
    {
        $appKey = (string) config('app.key');
        if (empty($appKey)) {
            throw new RuntimeException('Application key is missing. Cannot hash OTP securely.');
        }

        return hash_hmac('sha256', $otp, $appKey);
    }

    /**
     * Generate an unpredictable, cryptographically secure 6-digit numeric OTP.
     */
    public function generateOtp(): string
    {
        return (string) random_int(100000, 999999);
    }

    /**
     * Check if a destination is currently throttled by the resend cooldown.
     *
     * @return array [can_send => bool, retry_after_seconds => int, active_challenge => ?OtpChallenge]
     */
    public function checkCooldown(string $destination, string $purpose): array
    {
        $cooldownSeconds = (int) config('otp.resend_cooldown_seconds', 60);

        $latestChallenge = OtpChallenge::where('destination', $destination)
            ->where('purpose', $purpose)
            ->whereNull('invalidated_at')
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();

        if ($latestChallenge && $latestChallenge->last_sent_at) {
            $elapsedSeconds = now()->diffInSeconds($latestChallenge->last_sent_at, false);
            // If last_sent_at was recent, diffInSeconds with absolute=false will be negative or close
            $secondsSinceSent = now()->timestamp - $latestChallenge->last_sent_at->timestamp;

            if ($secondsSinceSent < $cooldownSeconds) {
                return [
                    'can_send' => false,
                    'retry_after_seconds' => $cooldownSeconds - $secondsSinceSent,
                    'active_challenge' => $latestChallenge,
                ];
            }
        }

        return [
            'can_send' => true,
            'retry_after_seconds' => 0,
            'active_challenge' => $latestChallenge,
        ];
    }

    /**
     * Create an OTP challenge and deliver it via Email.
     */
    public function createAndSendEmailOtp(
        string $email,
        string $purpose,
        ?PendingRegistration $pending = null,
        ?User $user = null
    ): array {
        $cooldownCheck = $this->checkCooldown($email, $purpose);
        if (! $cooldownCheck['can_send']) {
            return [
                'success' => false,
                'error' => 'cooldown',
                'message' => "Please wait {$cooldownCheck['retry_after_seconds']} seconds before requesting another code.",
                'retry_after' => $cooldownCheck['retry_after_seconds'],
            ];
        }

        $activeChallenge = $cooldownCheck['active_challenge'];
        $resendCount = $activeChallenge ? $activeChallenge->resend_count + 1 : 0;
        $maxResends = (int) config('otp.max_resends', 5);

        if ($resendCount > $maxResends) {
            return [
                'success' => false,
                'error' => 'max_resends',
                'message' => 'Maximum verification attempts reached for this session. Please start over later.',
            ];
        }

        $otp = $this->generateOtp();
        $codeHash = $this->hashOtp($otp);
        $ttlMinutes = (int) config('otp.ttl_minutes', 5);
        $expiresAt = now()->addMinutes($ttlMinutes);

        return DB::transaction(function () use ($email, $purpose, $pending, $user, $otp, $codeHash, $expiresAt, $resendCount, $ttlMinutes) {
            // Invalidate any previously active challenges for this destination & purpose
            OtpChallenge::where('destination', $email)
                ->where('purpose', $purpose)
                ->whereNull('invalidated_at')
                ->whereNull('consumed_at')
                ->update(['invalidated_at' => now()]);

            $challenge = OtpChallenge::create([
                'user_id' => $user?->id,
                'pending_registration_id' => $pending?->id,
                'purpose' => $purpose,
                'channel' => 'email',
                'destination' => $email,
                'code_hash' => $codeHash,
                'expires_at' => $expiresAt,
                'attempt_count' => 0,
                'max_attempts' => (int) config('otp.max_attempts', 5),
                'resend_count' => $resendCount,
                'last_sent_at' => now(),
            ]);

            try {
                Mail::to($email)->send(new OtpVerificationMail($otp, $purpose, $ttlMinutes));
            } catch (Exception $e) {
                // Safe logging: Never log the OTP value itself!
                Log::error('Failed to send verification email: ' . $e->getMessage(), [
                    'destination_masked' => $this->phoneService->maskEmail($email),
                    'purpose' => $purpose,
                    'challenge_id' => $challenge->id,
                ]);

                // Invalidate this challenge so the user isn't locked out
                $challenge->update(['invalidated_at' => now()]);

                $errorMessage = "We couldn't send a verification code. Please try again shortly.";

                if (str_contains($e->getMessage(), '534') || str_contains($e->getMessage(), 'Application-specific password')) {
                    $errorMessage = "Gmail SMTP requires a 16-character Google App Password instead of your normal account password. Please create an App Password at myaccount.google.com/apppasswords and update MAIL_PASSWORD in .env.";
                } elseif (str_contains($e->getMessage(), 'Failed to authenticate on SMTP server')) {
                    $errorMessage = "SMTP authentication failed. Please check your MAIL_USERNAME and MAIL_PASSWORD in .env.";
                }

                return [
                    'success' => false,
                    'error' => 'delivery_failed',
                    'message' => $errorMessage,
                ];
            }

            return [
                'success' => true,
                'challenge_id' => $challenge->id,
                'expires_at' => $expiresAt,
                'ttl_seconds' => $ttlMinutes * 60,
                'masked_destination' => $this->phoneService->maskEmail($email),
            ];
        });
    }

    /**
     * Create an OTP challenge and deliver it via SMS.
     */
    public function createAndSendSmsOtp(
        string $phone,
        string $purpose,
        ?PendingRegistration $pending = null,
        ?User $user = null
    ): array {
        $normalized = $this->phoneService->normalize($phone);
        if (! $normalized || ! $this->phoneService->isValid($normalized)) {
            return [
                'success' => false,
                'error' => 'invalid_phone',
                'message' => 'Enter a valid mobile number with country code.',
            ];
        }

        $cooldownCheck = $this->checkCooldown($normalized, $purpose);
        if (! $cooldownCheck['can_send']) {
            return [
                'success' => false,
                'error' => 'cooldown',
                'message' => "Please wait {$cooldownCheck['retry_after_seconds']} seconds before requesting another code.",
                'retry_after' => $cooldownCheck['retry_after_seconds'],
            ];
        }

        $activeChallenge = $cooldownCheck['active_challenge'];
        $resendCount = $activeChallenge ? $activeChallenge->resend_count + 1 : 0;
        $maxResends = (int) config('otp.max_resends', 5);

        if ($resendCount > $maxResends) {
            return [
                'success' => false,
                'error' => 'max_resends',
                'message' => 'Maximum verification requests exceeded. Please try again later.',
            ];
        }

        $otp = $this->generateOtp();
        $codeHash = $this->hashOtp($otp);
        $ttlMinutes = (int) config('otp.ttl_minutes', 5);
        $expiresAt = now()->addMinutes($ttlMinutes);

        return DB::transaction(function () use ($normalized, $purpose, $pending, $user, $otp, $codeHash, $expiresAt, $resendCount, $ttlMinutes) {
            // Invalidate any previously active challenges
            OtpChallenge::where('destination', $normalized)
                ->where('purpose', $purpose)
                ->whereNull('invalidated_at')
                ->whereNull('consumed_at')
                ->update(['invalidated_at' => now()]);

            $challenge = OtpChallenge::create([
                'user_id' => $user?->id,
                'pending_registration_id' => $pending?->id,
                'purpose' => $purpose,
                'channel' => 'sms',
                'destination' => $normalized,
                'code_hash' => $codeHash,
                'expires_at' => $expiresAt,
                'attempt_count' => 0,
                'max_attempts' => (int) config('otp.max_attempts', 5),
                'resend_count' => $resendCount,
                'last_sent_at' => now(),
            ]);

            try {
                $delivered = $this->smsProvider->sendOtp($normalized, $otp, $ttlMinutes);
                if (! $delivered) {
                    throw new RuntimeException('SMS provider reported delivery failure.');
                }
            } catch (Exception $e) {
                Log::error('Failed to send verification SMS: ' . $e->getMessage(), [
                    'destination_masked' => $this->phoneService->mask($normalized),
                    'purpose' => $purpose,
                    'challenge_id' => $challenge->id,
                ]);

                $challenge->update(['invalidated_at' => now()]);

                $errorMessage = "We couldn't send an SMS. Please try again shortly.";
                if ($e instanceof RuntimeException && str_contains(strtolower($e->getMessage()), 'not configured')) {
                    $errorMessage = $e->getMessage() . " Please check your .env SMS provider settings.";
                }

                return [
                    'success' => false,
                    'error' => 'delivery_failed',
                    'message' => $errorMessage,
                ];
            }

            $devCode = (app()->environment(['local', 'testing']) && in_array(config('otp.sms.provider'), ['log', 'testing'])) ? $otp : null;

            return [
                'success' => true,
                'challenge_id' => $challenge->id,
                'expires_at' => $expiresAt,
                'ttl_seconds' => $ttlMinutes * 60,
                'masked_destination' => $this->phoneService->mask($normalized),
                'dev_code' => $devCode,
            ];
        });
    }

    /**
     * Atomically verify an OTP challenge with concurrency locks and strict security checks.
     *
     * @param string $destination Email or normalized phone number
     * @param string $purpose Required matching purpose ('registration_email', 'registration_phone', etc.)
     * @param string $code Raw 6-digit user input
     * @param int|null $challengeId Optional explicit challenge ID
     * @return array Result payload with status, message, and challenge model
     */
    public function verifyOtp(
        string $destination,
        string $purpose,
        string $code,
        ?int $challengeId = null
    ): array {
        $code = trim($code);

        if (! preg_match('/^\d{6}$/', $code)) {
            return [
                'success' => false,
                'error' => 'invalid_format',
                'message' => 'Enter the six-digit code.',
            ];
        }

        return DB::transaction(function () use ($destination, $purpose, $code, $challengeId) {
            $query = OtpChallenge::where('destination', $destination)
                ->where('purpose', $purpose)
                ->lockForUpdate();

            if ($challengeId) {
                $query->where('id', $challengeId);
            } else {
                $query->latest('id');
            }

            /** @var OtpChallenge|null $challenge */
            $challenge = $query->first();

            if (! $challenge) {
                return [
                    'success' => false,
                    'error' => 'not_found',
                    'message' => 'No active verification code found. Please request a new code.',
                ];
            }

            // Invalidation check
            if ($challenge->isInvalidated()) {
                return [
                    'success' => false,
                    'error' => 'invalidated',
                    'message' => 'This code has been replaced by a newer request. Please enter the latest code.',
                ];
            }

            // Consumption check
            if ($challenge->isConsumed()) {
                return [
                    'success' => false,
                    'error' => 'consumed',
                    'message' => 'This verification code has already been used. Request a new code to continue.',
                ];
            }

            // Expiration check (authoritative server-side check)
            if ($challenge->isExpired()) {
                return [
                    'success' => false,
                    'error' => 'expired',
                    'message' => 'Your verification code has expired. Request a new code to continue.',
                ];
            }

            // Maximum attempts check
            if ($challenge->hasExceededAttempts()) {
                return [
                    'success' => false,
                    'error' => 'too_many_attempts',
                    'message' => 'Too many attempts. Request a new code later.',
                ];
            }

            // Increment attempt count atomically
            $challenge->increment('attempt_count');

            // Cryptographic comparison using hash_equals against HMAC
            $expectedHash = $this->hashOtp($code);

            if (! hash_equals($challenge->code_hash, $expectedHash)) {
                $remainingAttempts = max(0, $challenge->max_attempts - $challenge->attempt_count);

                if ($remainingAttempts <= 0) {
                    return [
                        'success' => false,
                        'error' => 'too_many_attempts',
                        'message' => 'Too many attempts. Request a new code later.',
                    ];
                }

                return [
                    'success' => false,
                    'error' => 'incorrect',
                    'message' => 'The code you entered is incorrect. Please try again.',
                    'attempts_remaining' => $remainingAttempts,
                ];
            }

            // Successfully verified! Atomically mark verified and consumed
            $now = now();
            $challenge->update([
                'verified_at' => $now,
                'consumed_at' => $now,
            ]);

            return [
                'success' => true,
                'challenge' => $challenge,
                'message' => 'Verification successful.',
            ];
        });
    }

    /**
     * Retrieve the currently active, unconsumed challenge for a destination and purpose.
     */
    public function getActiveChallenge(string $destination, string $purpose): ?OtpChallenge
    {
        return OtpChallenge::where('destination', $destination)
            ->where('purpose', $purpose)
            ->whereNull('invalidated_at')
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();
    }
}
