<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class TwilioSmsProvider implements SmsProviderInterface
{
    protected ?string $sid;
    protected ?string $token;
    protected ?string $from;

    public function __construct()
    {
        $this->sid = config('otp.sms.twilio.sid');
        $this->token = config('otp.sms.twilio.token');
        $this->from = config('otp.sms.twilio.from');
    }

    public function sendOtp(string $destination, string $otp, int $ttlMinutes = 5): bool
    {
        if (empty($this->sid) || empty($this->token) || empty($this->from)) {
            Log::error('Twilio SMS provider is selected but credentials are missing in environment.');
            throw new RuntimeException('Twilio SMS provider credentials are not configured.');
        }

        $message = "Your NexaGlam verification code is {$otp}. It expires in {$ttlMinutes} minutes. Please do not share this code.";

        try {
            $response = Http::withBasicAuth($this->sid, $this->token)
                ->asForm()
                ->post("https://api.twilio.com/2010-04-01/Accounts/{$this->sid}/Messages.json", [
                    'To' => $destination,
                    'From' => $this->from,
                    'Body' => $message,
                ]);

            if ($response->successful()) {
                return true;
            }

            Log::error('Twilio SMS delivery failed', [
                'status' => $response->status(),
                'error' => $response->json()['message'] ?? 'Unknown error',
            ]);

            return false;
        } catch (\Throwable $e) {
            Log::error('Twilio SMS connection exception: ' . $e->getMessage());
            return false;
        }
    }

    public function getProviderName(): string
    {
        return 'twilio';
    }
}
