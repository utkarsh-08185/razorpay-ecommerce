<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $guarded = [];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'total_discount' => 'decimal:2',
        'total_tax' => 'decimal:2',
        'shipping_total' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItems::class, 'order_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payments::class, 'order_id');
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payments::class, 'order_id')->latestOfMany();
    }

    public function returnLogs(): HasMany
    {
        return $this->hasMany(ReturnLog::class, 'order_id');
    }

    public function latestReturnLog(): HasOne
    {
        return $this->hasOne(ReturnLog::class, 'order_id')->latestOfMany();
    }

    public function getOrderNumberAttribute(): string
    {
        return $this->reference_id ?? 'ORD-' . str_pad($this->id, 6, '0', STR_PAD_LEFT);
    }

    public function getFormattedStatusAttribute(): string
    {
        return ucfirst($this->status);
    }

    public function getFormattedPaymentStatusAttribute(): string
    {
        return ucfirst($this->payment_status ?? 'pending');
    }
}
