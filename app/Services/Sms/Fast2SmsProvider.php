<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class Fast2SmsProvider implements SmsProviderInterface
{
    protected ?string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('otp.sms.fast2sms.api_key');
    }

    public function sendOtp(string $destination, string $otp, int $ttlMinutes = 5): bool
    {
        if (empty($this->apiKey)) {
            Log::error('Fast2SMS provider is selected but FAST2SMS_API_KEY is missing in .env.');
            throw new RuntimeException('Fast2SMS API key is not configured.');
        }

        // Fast2SMS accepts 10-digit Indian mobile numbers
        $cleanNumber = preg_replace('/[^\d]/', '', $destination);
        if (str_starts_with($cleanNumber, '91') && strlen($cleanNumber) === 12) {
            $cleanNumber = substr($cleanNumber, 2);
        }

        try {
            $response = Http::withHeaders([
                'authorization' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://www.fast2sms.com/dev/bulkV2', [
                'variables_values' => $otp,
                'route' => 'otp',
                'numbers' => $cleanNumber,
            ]);

            if ($response->successful()) {
                $body = $response->json();
                if (($body['return'] ?? false) === true) {
                    return true;
                }
                Log::error('Fast2SMS returned failure response', ['response' => $body]);
            } else {
                Log::error('Fast2SMS request failed', ['status' => $response->status(), 'body' => $response->body()]);
            }

            return false;
        } catch (\Throwable $e) {
            Log::error('Fast2SMS connection exception: ' . $e->getMessage());
            return false;
        }
    }

    public function getProviderName(): string
    {
        return 'fast2sms';
    }
}
