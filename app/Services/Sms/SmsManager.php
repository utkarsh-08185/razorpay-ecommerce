<?php

namespace App\Services\Sms;

use InvalidArgumentException;

class SmsManager
{
    protected array $providers = [];

    public function resolve(?string $name = null): SmsProviderInterface
    {
        $name = $name ?? config('otp.sms.provider', 'log');

        if (! isset($this->providers[$name])) {
            $this->providers[$name] = $this->createProvider($name);
        }

        return $this->providers[$name];
    }

    protected function createProvider(string $name): SmsProviderInterface
    {
        return match ($name) {
            'log' => new LogSmsProvider(),
            'testing' => new TestingSmsProvider(),
            'twilio' => new TwilioSmsProvider(),
            'msg91' => new Msg91SmsProvider(),
            'fast2sms' => new Fast2SmsProvider(),
            default => throw new InvalidArgumentException("Unsupported SMS provider [{$name}]."),
        };
    }
}
