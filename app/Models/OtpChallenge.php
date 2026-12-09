<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OtpChallenge extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pending_registration_id',
        'purpose',
        'channel',
        'destination',
        'code_hash',
        'expires_at',
        'attempt_count',
        'max_attempts',
        'resend_count',
        'last_sent_at',
        'verified_at',
        'consumed_at',
        'invalidated_at',
    ];

    protected $hidden = [
        'code_hash',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'last_sent_at' => 'datetime',
            'verified_at' => 'datetime',
            'consumed_at' => 'datetime',
            'invalidated_at' => 'datetime',
            'attempt_count' => 'integer',
            'max_attempts' => 'integer',
            'resend_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pendingRegistration(): BelongsTo
    {
        return $this->belongsTo(PendingRegistration::class, 'pending_registration_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function isConsumed(): bool
    {
        return ! is_null($this->consumed_at);
    }

    public function isInvalidated(): bool
    {
        return ! is_null($this->invalidated_at);
    }

    public function hasExceededAttempts(): bool
    {
        return $this->attempt_count >= $this->max_attempts;
    }

    public function isUsable(): bool
    {
        return ! $this->isConsumed()
            && ! $this->isInvalidated()
            && ! $this->isExpired()
            && ! $this->hasExceededAttempts();
    }
}
