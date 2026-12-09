<?php

namespace App\Services\Sms;

interface SmsProviderInterface
{
    /**
     * Send an OTP verification code to a verified international phone number.
     *
     * @param string $destination E.164 formatted phone number
     * @param string $otp 6-digit verification code
     * @param int $ttlMinutes Lifetime in minutes
     * @return bool True if successfully dispatched to carrier/gateway
     */
    public function sendOtp(string $destination, string $otp, int $ttlMinutes = 5): bool;

    /**
     * Get the identifier name of this provider.
     */
    public function getProviderName(): string;
}
