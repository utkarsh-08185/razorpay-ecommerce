<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Log;

class LogSmsProvider implements SmsProviderInterface
{
    public function sendOtp(string $destination, string $otp, int $ttlMinutes = 5): bool
    {
        // Security requirement: Never log raw OTP secrets in production.
        // In local/testing development, log delivery metadata without leaking secrets to third-party log forwarders.
        $environment = config('app.env');

        if ($environment === 'production') {
            Log::info("SMS OTP dispatched to destination via log provider", [
                'provider' => 'log',
                'destination_masked' => substr($destination, 0, 3) . '***' . substr($destination, -4),
                'ttl_minutes' => $ttlMinutes,
            ]);
        } else {
            // Local dev logging for inspection without exposing plain OTP in production
            Log::channel('single')->info("NexaGlam SMS OTP dispatched", [
                'provider' => 'log',
                'destination' => $destination,
                'ttl_minutes' => $ttlMinutes,
                'dev_code_hint' => app()->environment(['local', 'testing']) ? $otp : 'REDACTED',
            ]);
        }

        return true;
    }

    public function getProviderName(): string
    {
        return 'log';
    }
}
