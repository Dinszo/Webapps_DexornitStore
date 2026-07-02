<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'amount',
        'payment_method',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    /**
     * Get the order that owns the payment.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Mark the payment as successful.
     */
    public function markAsSuccess(): bool
    {
        if ($this->status === 'success') {
            return false;
        }

        $this->status = 'success';
        $this->paid_at = now();
        return $this->save();
    }

    /**
     * Check if the payment is successful.
     */
    public function isSuccess(): bool
    {
        return $this->status === 'success';
    }
}
