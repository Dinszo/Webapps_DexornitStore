<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DigitalStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_variant_id',
        'account_type',
        'username',
        'email',
        'password',
        'license_code',
        'notes',
        'status',
        'order_item_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the variant that owns the digital stock.
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    /**
     * Get the order item that owns the digital stock.
     */
    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class, 'order_item_id');
    }

    /**
     * Scope a query to only include available digital stocks.
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    /**
     * Scope a query to only include digital stocks for a specific variant.
     */
    public function scopeForVariant($query, $variantId)
    {
        return $query->where('product_variant_id', $variantId);
    }

    /**
     * Reserve the digital stock.
     */
    public function reserve(): bool
    {
        if ($this->status !== 'available') {
            return false;
        }

        $this->status = 'reserved';
        return $this->save();
    }

    /**
     * Mark the digital stock as sold.
     */
    public function markAsSold(): bool
    {
        if ($this->status !== 'reserved') {
            return false;
        }

        $this->status = 'sold';
        return $this->save();
    }

    /**
     * Release the digital stock back to available.
     */
    public function release(): bool
    {
        if ($this->status !== 'reserved') {
            return false;
        }

        $this->status = 'available';
        $this->order_item_id = null;
        return $this->save();
    }
    
    /**
     * Check if account type is credentials
     */
    public function isCredentials(): bool
    {
        return $this->account_type === 'credentials';
    }
    
    /**
     * Check if account type is license
     */
    public function isLicense(): bool
    {
        return $this->account_type === 'license';
    }
    
    /**
     * Get display identifier (email or username)
     */
    public function getDisplayIdentifier(): string
    {
        if ($this->isCredentials()) {
            return $this->email ?? $this->username ?? 'N/A';
        }
        
        return $this->license_code ?? 'N/A';
    }
}
