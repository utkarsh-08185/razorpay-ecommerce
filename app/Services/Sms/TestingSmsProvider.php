<?php

namespace App\Services\Sms;

class TestingSmsProvider implements SmsProviderInterface
{
    public static array $sentMessages = [];

    public function sendOtp(string $destination, string $otp, int $ttlMinutes = 5): bool
    {
        self::$sentMessages[] = [
            'destination' => $destination,
            'otp' => $otp,
            'ttl_minutes' => $ttlMinutes,
            'timestamp' => now(),
        ];

        return true;
    }

    public function getProviderName(): string
    {
        return 'testing';
    }

    public static function reset(): void
    {
        self::$sentMessages = [];
    }

    public static function count(): int
    {
        return count(self::$sentMessages);
    }

    public static function lastFor(string $destination): ?array
    {
        for ($i = count(self::$sentMessages) - 1; $i >= 0; $i--) {
            if (self::$sentMessages[$i]['destination'] === $destination) {
                return self::$sentMessages[$i];
            }
        }
        return null;
    }
}
