<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\DigitalStock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StockRequestValidationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected ProductVariant $variant;

    protected function setUp(): void
    {
        parent::setUp();

        // Create admin user
        $this->admin = User::factory()->create(['role' => 'admin']);

        // Create a product and variant for testing
        $product = Product::factory()->create();
        $this->variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
        ]);
    }

    #[Test]
    public function store_stock_request_requires_account_type()
    {
        $response = $this->actingAs($this->admin)
            ->postJson("/admin/stocks/variant/{$this->variant->id}", [
                'email' => 'test@example.com',
                'password' => 'password123',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['account_type']);
    }

    #[Test]
    public function store_stock_request_requires_credentials_for_credentials_type()
    {
        // Missing email/username AND password
        $response = $this->actingAs($this->admin)
            ->postJson("/admin/stocks/variant/{$this->variant->id}", [
                'account_type' => 'credentials',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password']);
    }

    #[Test]
    public function store_stock_request_requires_license_code_for_license_type()
    {
        $response = $this->actingAs($this->admin)
            ->postJson("/admin/stocks/variant/{$this->variant->id}", [
                'account_type' => 'license',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['license_code']);
    }

    #[Test]
    public function store_stock_request_accepts_valid_credentials()
    {
        $response = $this->actingAs($this->admin)
            ->postJson("/admin/stocks/variant/{$this->variant->id}", [
                'account_type' => 'credentials',
                'email' => 'user@example.com',
                'password' => 'securepass123',
                'notes' => 'Test account',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'stock' => ['id', 'account_type', 'email', 'password', 'status'],
            ]);

        $this->assertDatabaseHas('digital_stocks', [
            'product_variant_id' => $this->variant->id,
            'account_type' => 'credentials',
            'email' => 'user@example.com',
            'status' => 'available',
        ]);
    }

    #[Test]
    public function store_stock_request_accepts_valid_license()
    {
        $response = $this->actingAs($this->admin)
            ->postJson("/admin/stocks/variant/{$this->variant->id}", [
                'account_type' => 'license',
                'license_code' => 'ABC123-DEF456-GHI789',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'stock' => ['id', 'account_type', 'license_code', 'status'],
            ]);

        $this->assertDatabaseHas('digital_stocks', [
            'product_variant_id' => $this->variant->id,
            'account_type' => 'license',
            'license_code' => 'ABC123-DEF456-GHI789',
            'status' => 'available',
        ]);
    }

    #[Test]
    public function update_stock_request_prevents_editing_sold_stocks()
    {
        // Create a sold stock
        $stock = DigitalStock::factory()->create([
            'product_variant_id' => $this->variant->id,
            'account_type' => 'credentials',
            'email' => 'sold@example.com',
            'password' => 'password',
            'status' => 'sold',
        ]);

        $response = $this->actingAs($this->admin)
            ->patchJson("/admin/stocks/{$stock->id}", [
                'account_type' => 'credentials',
                'email' => 'newemail@example.com',
                'password' => 'newpassword',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }

    #[Test]
    public function update_stock_request_prevents_editing_reserved_stocks()
    {
        // Create a reserved stock
        $stock = DigitalStock::factory()->create([
            'product_variant_id' => $this->variant->id,
            'account_type' => 'credentials',
            'email' => 'reserved@example.com',
            'password' => 'password',
            'status' => 'reserved',
        ]);

        $response = $this->actingAs($this->admin)
            ->patchJson("/admin/stocks/{$stock->id}", [
                'account_type' => 'credentials',
                'email' => 'newemail@example.com',
                'password' => 'newpassword',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }

    #[Test]
    public function update_stock_request_allows_editing_available_stocks()
    {
        // Create an available stock
        $stock = DigitalStock::factory()->create([
            'product_variant_id' => $this->variant->id,
            'account_type' => 'credentials',
            'email' => 'available@example.com',
            'password' => 'oldpassword',
            'status' => 'available',
        ]);

        $response = $this->actingAs($this->admin)
            ->patchJson("/admin/stocks/{$stock->id}", [
                'account_type' => 'credentials',
                'email' => 'updated@example.com',
                'password' => 'newpassword',
            ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'stock' => ['id', 'account_type', 'email', 'password', 'status'],
            ]);

        $this->assertDatabaseHas('digital_stocks', [
            'id' => $stock->id,
            'email' => 'updated@example.com',
            'password' => 'newpassword',
        ]);
    }

    #[Test]
    public function bulk_import_request_requires_data_and_account_type()
    {
        $response = $this->actingAs($this->admin)
            ->postJson("/admin/stocks/variant/{$this->variant->id}/bulk", []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['data', 'account_type']);
    }

    #[Test]
    public function bulk_import_request_accepts_valid_data()
    {
        $bulkData = "user1@example.com|password1\nuser2@example.com|password2";

        $response = $this->actingAs($this->admin)
            ->postJson("/admin/stocks/variant/{$this->variant->id}/bulk", [
                'data' => $bulkData,
                'account_type' => 'credentials',
            ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'imported',
                'failed',
                'errors',
            ]);

        $this->assertDatabaseHas('digital_stocks', [
            'product_variant_id' => $this->variant->id,
            'email' => 'user1@example.com',
            'password' => 'password1',
        ]);

        $this->assertDatabaseHas('digital_stocks', [
            'product_variant_id' => $this->variant->id,
            'email' => 'user2@example.com',
            'password' => 'password2',
        ]);
    }
}
