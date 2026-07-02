<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id',
        'variant_name',
        'price',
        'wholesale_price',
        'description',
        // 'stock' removed - now calculated dynamically from digital_stocks
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'wholesale_price' => 'decimal:2',
        // 'stock' removed - now dynamic accessor
    ];

    /**
     * Get the product that owns the variant.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the digital stocks for the variant.
     */
    public function digitalStocks()
    {
        return $this->hasMany(DigitalStock::class, 'product_variant_id');
    }
    
    /**
     * Get available stock count (dynamic calculation)
     */
    public function getAvailableStockAttribute(): int
    {
        return $this->digitalStocks()
            ->where('status', 'available')
            ->count();
    }
    
    /**
     * Get reserved stock count
     */
    public function getReservedStockAttribute(): int
    {
        return $this->digitalStocks()
            ->where('status', 'reserved')
            ->count();
    }
    
    /**
     * Get sold stock count
     */
    public function getSoldStockAttribute(): int
    {
        return $this->digitalStocks()
            ->where('status', 'sold')
            ->count();
    }
    
    /**
     * Get total stock count (all statuses)
     */
    public function getTotalStockAttribute(): int
    {
        return $this->digitalStocks()->count();
    }
    
    /**
     * Check if variant has enough available stock
     */
    public function hasAvailableStock(int $quantity): bool
    {
        return $this->available_stock >= $quantity;
    }
}
