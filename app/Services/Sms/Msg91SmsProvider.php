<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class Msg91SmsProvider implements SmsProviderInterface
{
    protected ?string $authKey;
    protected ?string $templateId;
    protected ?string $senderId;

    public function __construct()
    {
        $this->authKey = config('otp.sms.msg91.auth_key');
        $this->templateId = config('otp.sms.msg91.template_id');
        $this->senderId = config('otp.sms.msg91.sender_id');
    }

    public function sendOtp(string $destination, string $otp, int $ttlMinutes = 5): bool
    {
        if (empty($this->authKey)) {
            Log::error('MSG91 SMS provider is selected but MSG91_AUTH_KEY is missing in .env.');
            throw new RuntimeException('MSG91 SMS provider credentials are not configured.');
        }

        // Normalize destination without '+' (e.g. 919876543210)
        $cleanNumber = preg_replace('/[^\d]/', '', $destination);

        try {
            $payload = [
                'template_id' => $this->templateId,
                'mobile' => $cleanNumber,
                'otp' => $otp,
                'otp_expiry' => $ttlMinutes,
            ];

            $response = Http::withHeaders([
                'authkey' => $this->authKey,
                'Content-Type' => 'application/json',
            ])->post('https://control.msg91.com/api/v5/otp', $payload);

            if ($response->successful()) {
                $body = $response->json();
                if (($body['type'] ?? '') === 'success' || ($body['status'] ?? '') === 'success') {
                    return true;
                }
                Log::error('MSG91 API returned non-success response', ['response' => $body]);
            } else {
                Log::error('MSG91 API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }

            return false;
        } catch (\Throwable $e) {
            Log::error('MSG91 SMS connection exception: ' . $e->getMessage());
            return false;
        }
    }

    public function getProviderName(): string
    {
        return 'msg91';
    }
}
