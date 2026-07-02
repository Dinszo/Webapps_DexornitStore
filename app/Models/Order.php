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

    protected $fillable = [
        'user_id',
        'order_number',
        'total_amount',
        'status',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    /**
     * Get the user that owns the order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the items for the order.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the payment associated with the order.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Get the delivery associated with the order.
     */
    public function delivery(): HasOne
    {
        return $this->hasOne(Delivery::class);
    }

    /**
     * Scope a query to only include orders for a specific customer.
     */
    public function scopeForCustomer($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to filter orders by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Generate a unique order number.
     */
    public function generateOrderNumber(): string
    {
        $date = now()->format('Ymd');
        $random = str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
        
        return "ORD-{$date}-{$random}";
    }

    /**
     * Calculate the total amount for the order.
     */
    public function calculateTotal(): float
    {
        return (float) $this->items()->sum('subtotal');
    }

    /**
     * Mark the order as paid.
     */
    public function markAsPaid(): bool
    {
        if ($this->status !== 'pending') {
            return false;
        }

        $this->status = 'paid';
        return $this->save();
    }

    /**
     * Mark the order as completed.
     */
    public function markAsCompleted(): bool
    {
        if ($this->status !== 'paid') {
            return false;
        }

        $this->status = 'completed';
        return $this->save();
    }

    /**
     * Cancel the order.
     */
    public function cancel(): bool
    {
        if (!in_array($this->status, ['pending', 'paid'])) {
            return false;
        }

        $this->status = 'cancelled';
        return $this->save();
    }
}
