<?php

namespace App\Services;

use InvalidArgumentException;

class PhoneService
{
    /**
     * Normalize an input phone number into standardized E.164 format.
     * E.164 format begins with a leading '+' followed by 7 to 15 digits.
     * 
     * Supports input with country code (e.g. "+91 99250 70310", "+1 (555) 234-5678", "00919925070310")
     * or standard 10-digit Indian numbers ("9925070310"), defaulting to +91.
     */
    public function normalize(?string $phone, string $defaultCountryPrefix = '+91'): ?string
    {
        if (empty($phone)) {
            return null;
        }

        $cleaned = trim($phone);

        // Replace leading 00 with +
        if (str_starts_with($cleaned, '00')) {
            $cleaned = '+' . substr($cleaned, 2);
        }

        // If starts with +, strip spaces, dashes, brackets
        if (str_starts_with($cleaned, '+')) {
            $digitsOnly = preg_replace('/[^\d]/', '', substr($cleaned, 1));
            if (strlen($digitsOnly) < 7 || strlen($digitsOnly) > 15) {
                return null;
            }
            return '+' . $digitsOnly;
        }

        // Strip non-digits
        $digitsOnly = preg_replace('/[^\d]/', '', $cleaned);

        // Standard 10-digit mobile number check (e.g. Indian mobile: starts with 6, 7, 8, or 9)
        if (strlen($digitsOnly) === 10) {
            $prefixDigits = ltrim($defaultCountryPrefix, '+');
            return '+' . $prefixDigits . $digitsOnly;
        }

        // 11 digits starting with 0 (e.g., 09925070310)
        if (strlen($digitsOnly) === 11 && str_starts_with($digitsOnly, '0')) {
            $prefixDigits = ltrim($defaultCountryPrefix, '+');
            return '+' . $prefixDigits . substr($digitsOnly, 1);
        }

        // 12 digits starting with 91 (e.g. 919925070310)
        if (strlen($digitsOnly) === 12 && str_starts_with($digitsOnly, '91')) {
            return '+' . $digitsOnly;
        }

        // 11 digits starting with 1 (e.g. US 15552345678)
        if (strlen($digitsOnly) === 11 && str_starts_with($digitsOnly, '1')) {
            return '+' . $digitsOnly;
        }

        // Fallback check if it fits E.164 length
        if (strlen($digitsOnly) >= 8 && strlen($digitsOnly) <= 15) {
            return '+' . $digitsOnly;
        }

        return null;
    }

    /**
     * Validate whether a phone number can be normalized and meets E.164 requirements.
     */
    public function isValid(?string $phone): bool
    {
        $normalized = $this->normalize($phone);
        if (! $normalized) {
            return false;
        }

        // Valid E.164 regex: + followed by 8 to 15 digits
        return (bool) preg_match('/^\+[1-9]\d{7,14}$/', $normalized);
    }

    /**
     * Mask a phone number for secure UI display.
     * Example: +91 99250 70310 -> +91 ******0310
     */
    public function mask(?string $phone): string
    {
        if (empty($phone)) {
            return '******';
        }

        $normalized = $this->normalize($phone) ?? $phone;

        // Extract country code and last 4 digits
        if (preg_match('/^(\+\d{1,3})(\d+)(\d{4})$/', $normalized, $matches)) {
            $country = $matches[1];
            $lastFour = $matches[3];
            return "{$country} ******{$lastFour}";
        }

        $len = strlen($normalized);
        if ($len <= 4) {
            return str_repeat('*', $len);
        }

        return substr($normalized, 0, 2) . str_repeat('*', max(4, $len - 6)) . substr($normalized, -4);
    }

    /**
     * Mask an email address for secure UI display.
     * Example: utkarsh@example.com -> u***@example.com
     */
    public function maskEmail(?string $email): string
    {
        if (empty($email) || ! str_contains($email, '@')) {
            return '***@***';
        }

        [$local, $domain] = explode('@', $email, 2);

        $localLen = strlen($local);
        if ($localLen <= 1) {
            $maskedLocal = '*';
        } elseif ($localLen === 2) {
            $maskedLocal = $local[0] . '*';
        } else {
            $maskedLocal = $local[0] . '***' . $local[$localLen - 1];
        }

        return $maskedLocal . '@' . $domain;
    }
}
