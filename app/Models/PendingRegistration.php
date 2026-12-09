<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PendingRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'token',
        'name',
        'email',
        'phone',
        'phone_normalized',
        'password_hash',
        'age',
        'date_of_birth',
        'email_verified_at',
        'phone_verified_at',
        'expires_at',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'expires_at' => 'datetime',
            'date_of_birth' => 'date',
            'age' => 'integer',
        ];
    }

    public function otpChallenges(): HasMany
    {
        return $this->hasMany(OtpChallenge::class, 'pending_registration_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function hasVerifiedEmail(): bool
    {
        return ! is_null($this->email_verified_at);
    }

    public function hasVerifiedPhone(): bool
    {
        return ! is_null($this->phone_verified_at);
    }

    public function hasVerifiedBoth(): bool
    {
        return $this->hasVerifiedEmail() && $this->hasVerifiedPhone();
    }
}
