<?php

namespace Tests\Unit;

use App\Models\ProductVariant;
use App\Models\Product;
use App\Models\DigitalStock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductVariantTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that available_stock accessor returns correct count
     */
    public function test_available_stock_accessor_returns_correct_count(): void
    {
        // Arrange: Create a product variant with digital stocks
        $variant = ProductVariant::factory()->create();
        
        // Create 5 available stocks
        DigitalStock::factory()->count(5)->create([
            'product_variant_id' => $variant->id,
            'status' => 'available'
        ]);
        
        // Create 2 reserved stocks (should not be counted)
        DigitalStock::factory()->count(2)->create([
            'product_variant_id' => $variant->id,
            'status' => 'reserved'
        ]);

        // Act & Assert
        $this->assertEquals(5, $variant->available_stock);
    }

    /**
     * Test that reserved_stock accessor returns correct count
     */
    public function test_reserved_stock_accessor_returns_correct_count(): void
    {
        // Arrange
        $variant = ProductVariant::factory()->create();
        
        DigitalStock::factory()->count(3)->create([
            'product_variant_id' => $variant->id,
            'status' => 'reserved'
        ]);
        
        DigitalStock::factory()->count(2)->create([
            'product_variant_id' => $variant->id,
            'status' => 'available'
        ]);

        // Act & Assert
        $this->assertEquals(3, $variant->reserved_stock);
    }

    /**
     * Test that sold_stock accessor returns correct count
     */
    public function test_sold_stock_accessor_returns_correct_count(): void
    {
        // Arrange
        $variant = ProductVariant::factory()->create();
        
        DigitalStock::factory()->count(4)->create([
            'product_variant_id' => $variant->id,
            'status' => 'sold'
        ]);
        
        DigitalStock::factory()->count(1)->create([
            'product_variant_id' => $variant->id,
            'status' => 'available'
        ]);

        // Act & Assert
        $this->assertEquals(4, $variant->sold_stock);
    }

    /**
     * Test that total_stock accessor returns correct count of all stocks
     */
    public function test_total_stock_accessor_returns_all_stocks(): void
    {
        // Arrange
        $variant = ProductVariant::factory()->create();
        
        DigitalStock::factory()->count(5)->create([
            'product_variant_id' => $variant->id,
            'status' => 'available'
        ]);
        
        DigitalStock::factory()->count(3)->create([
            'product_variant_id' => $variant->id,
            'status' => 'reserved'
        ]);
        
        DigitalStock::factory()->count(2)->create([
            'product_variant_id' => $variant->id,
            'status' => 'sold'
        ]);

        // Act & Assert
        $this->assertEquals(10, $variant->total_stock);
    }

    /**
     * Test hasAvailableStock returns true when enough stock
     */
    public function test_has_available_stock_returns_true_when_enough_stock(): void
    {
        // Arrange
        $variant = ProductVariant::factory()->create();
        
        DigitalStock::factory()->count(10)->create([
            'product_variant_id' => $variant->id,
            'status' => 'available'
        ]);

        // Act & Assert
        $this->assertTrue($variant->hasAvailableStock(5));
        $this->assertTrue($variant->hasAvailableStock(10));
    }

    /**
     * Test hasAvailableStock returns false when not enough stock
     */
    public function test_has_available_stock_returns_false_when_not_enough_stock(): void
    {
        // Arrange
        $variant = ProductVariant::factory()->create();
        
        DigitalStock::factory()->count(3)->create([
            'product_variant_id' => $variant->id,
            'status' => 'available'
        ]);

        // Act & Assert
        $this->assertFalse($variant->hasAvailableStock(5));
        $this->assertFalse($variant->hasAvailableStock(10));
    }

    /**
     * Test hasAvailableStock edge case with zero stock
     */
    public function test_has_available_stock_with_zero_stock(): void
    {
        // Arrange
        $variant = ProductVariant::factory()->create();

        // Act & Assert
        $this->assertFalse($variant->hasAvailableStock(1));
        $this->assertTrue($variant->hasAvailableStock(0));
    }

    /**
     * Test that stock field is not in fillable array
     */
    public function test_stock_is_not_fillable(): void
    {
        // Arrange & Act
        $fillable = (new ProductVariant())->getFillable();

        // Assert
        $this->assertNotContains('stock', $fillable);
    }
}
