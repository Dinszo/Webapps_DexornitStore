<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'delivered_at',
        'delivery_content',
    ];

    protected $casts = [
        'delivered_at' => 'datetime',
        'delivery_content' => 'array',
    ];

    /**
     * Get the order that owns the delivery.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the delivery content as an array.
     */
    public function getContentArray(): array
    {
        return $this->delivery_content ?? [];
    }
}
