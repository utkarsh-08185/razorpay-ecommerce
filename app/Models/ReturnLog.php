<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReturnLog extends Model
{
    use HasFactory;

    protected $table = 'return_logs';

    protected $guarded = [];

    protected $casts = [
        'refund_amount' => 'decimal:2',
        'restocked' => 'boolean',
        'gateway_response' => 'array',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payments::class, 'payment_id');
    }

    public function getFormattedStatusAttribute(): string
    {
        return ucfirst($this->status ?? 'initiated');
    }
}
