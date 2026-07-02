<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductVariant;
use App\Models\DigitalStock;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StockControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private ProductVariant $variant;

    protected function setUp(): void
    {
        parent::setUp();

        // Create admin user
        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        // Create category, product, and variant
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
        ]);
        $this->variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
        ]);
    }

    public function test_index_returns_stocks_for_variant()
    {
        // Create some stocks
        DigitalStock::factory()->count(3)->create([
            'product_variant_id' => $this->variant->id,
            'status' => 'available',
        ]);

        $response = $this->actingAs($this->admin)
            ->getJson("/admin/stocks/variant/{$this->variant->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'account_type', 'status'],
                ],
                'meta' => ['total', 'available', 'reserved', 'sold'],
            ]);
    }

    public function test_store_creates_new_credential_stock()
    {
        $stockData = [
            'account_type' => 'credentials',
            'email' => 'test@example.com',
            'password' => 'password123',
            'notes' => 'Test stock',
        ];

        $response = $this->actingAs($this->admin)
            ->postJson("/admin/stocks/variant/{$this->variant->id}", $stockData);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Stock created successfully',
            ]);

        $this->assertDatabaseHas('digital_stocks', [
            'product_variant_id' => $this->variant->id,
            'account_type' => 'credentials',
            'email' => 'test@example.com',
            'status' => 'available',
        ]);
    }

    public function test_store_creates_new_license_stock()
    {
        $stockData = [
            'account_type' => 'license',
            'license_code' => 'XXXX-YYYY-ZZZZ-AAAA',
        ];

        $response = $this->actingAs($this->admin)
            ->postJson("/admin/stocks/variant/{$this->variant->id}", $stockData);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Stock created successfully',
            ]);

        $this->assertDatabaseHas('digital_stocks', [
            'product_variant_id' => $this->variant->id,
            'account_type' => 'license',
            'license_code' => 'XXXX-YYYY-ZZZZ-AAAA',
            'status' => 'available',
        ]);
    }

    public function test_store_validates_credentials_require_email_or_username()
    {
        $stockData = [
            'account_type' => 'credentials',
            'password' => 'password123',
            // Missing email and username
        ];

        $response = $this->actingAs($this->admin)
            ->postJson("/admin/stocks/variant/{$this->variant->id}", $stockData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_store_validates_license_requires_license_code()
    {
        $stockData = [
            'account_type' => 'license',
            // Missing license_code
        ];

        $response = $this->actingAs($this->admin)
            ->postJson("/admin/stocks/variant/{$this->variant->id}", $stockData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['license_code']);
    }

    public function test_update_modifies_available_stock()
    {
        $stock = DigitalStock::factory()->create([
            'product_variant_id' => $this->variant->id,
            'account_type' => 'credentials',
            'email' => 'old@example.com',
            'password' => 'oldpass',
            'status' => 'available',
        ]);

        $updateData = [
            'account_type' => 'credentials',
            'email' => 'new@example.com',
            'password' => 'newpass',
        ];

        $response = $this->actingAs($this->admin)
            ->patchJson("/admin/stocks/{$stock->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Stock updated successfully',
            ]);

        $this->assertDatabaseHas('digital_stocks', [
            'id' => $stock->id,
            'email' => 'new@example.com',
            'password' => 'newpass',
        ]);
    }

    public function test_update_rejects_sold_stock_modification()
    {
        $stock = DigitalStock::factory()->create([
            'product_variant_id' => $this->variant->id,
            'status' => 'sold',
        ]);

        $updateData = [
            'account_type' => 'credentials',
            'email' => 'new@example.com',
            'password' => 'newpass',
        ];

        $response = $this->actingAs($this->admin)
            ->patchJson("/admin/stocks/{$stock->id}", $updateData);

        $response->assertStatus(422)
            ->assertJson([
                'error' => 'Cannot edit sold or reserved stock',
            ]);
    }

    public function test_destroy_deletes_available_stock()
    {
        $stock = DigitalStock::factory()->create([
            'product_variant_id' => $this->variant->id,
            'status' => 'available',
        ]);

        $response = $this->actingAs($this->admin)
            ->deleteJson("/admin/stocks/{$stock->id}");

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Stock deleted successfully',
            ]);

        $this->assertDatabaseMissing('digital_stocks', [
            'id' => $stock->id,
        ]);
    }

    public function test_destroy_rejects_sold_stock_deletion()
    {
        $stock = DigitalStock::factory()->create([
            'product_variant_id' => $this->variant->id,
            'status' => 'sold',
        ]);

        $response = $this->actingAs($this->admin)
            ->deleteJson("/admin/stocks/{$stock->id}");

        $response->assertStatus(422)
            ->assertJson([
                'error' => 'Cannot delete sold stock',
            ]);

        $this->assertDatabaseHas('digital_stocks', [
            'id' => $stock->id,
        ]);
    }

    public function test_bulk_import_creates_multiple_credentials()
    {
        $bulkData = [
            'account_type' => 'credentials',
            'data' => "user1@email.com|pass123\nuser2@email.com|pass456\nuser3@email.com|pass789",
        ];

        $response = $this->actingAs($this->admin)
            ->postJson("/admin/stocks/variant/{$this->variant->id}/bulk", $bulkData);

        $response->assertStatus(200)
            ->assertJson([
                'imported' => 3,
                'failed' => 0,
            ]);

        $this->assertDatabaseHas('digital_stocks', [
            'product_variant_id' => $this->variant->id,
            'email' => 'user1@email.com',
        ]);

        $this->assertDatabaseHas('digital_stocks', [
            'product_variant_id' => $this->variant->id,
            'email' => 'user2@email.com',
        ]);
    }

    public function test_bulk_import_creates_multiple_licenses()
    {
        $bulkData = [
            'account_type' => 'license',
            'data' => "XXXX-YYYY-ZZZZ-AAAA\nBBBB-CCCC-DDDD-EEEE\nFFFF-GGGG-HHHH-IIII",
        ];

        $response = $this->actingAs($this->admin)
            ->postJson("/admin/stocks/variant/{$this->variant->id}/bulk", $bulkData);

        $response->assertStatus(200)
            ->assertJson([
                'imported' => 3,
                'failed' => 0,
            ]);

        $this->assertDatabaseHas('digital_stocks', [
            'product_variant_id' => $this->variant->id,
            'license_code' => 'XXXX-YYYY-ZZZZ-AAAA',
        ]);
    }

    public function test_parse_preview_validates_data_without_saving()
    {
        $previewData = [
            'account_type' => 'credentials',
            'data' => "user1@email.com|pass123\ninvalid_line\nuser2@email.com|pass456",
        ];

        $response = $this->actingAs($this->admin)
            ->postJson("/admin/stocks/parse", $previewData);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'preview' => [
                    '*' => ['line', 'status', 'data'],
                ],
                'summary' => ['total', 'valid', 'invalid'],
            ]);

        // Verify no data was saved
        $this->assertDatabaseMissing('digital_stocks', [
            'email' => 'user1@email.com',
        ]);
    }

    public function test_index_filters_by_search()
    {
        DigitalStock::factory()->create([
            'product_variant_id' => $this->variant->id,
            'email' => 'search@example.com',
            'status' => 'available',
        ]);

        DigitalStock::factory()->create([
            'product_variant_id' => $this->variant->id,
            'email' => 'other@example.com',
            'status' => 'available',
        ]);

        $response = $this->actingAs($this->admin)
            ->getJson("/admin/stocks/variant/{$this->variant->id}?search=search");

        $response->assertStatus(200);
        
        $data = $response->json('data');
        $this->assertCount(1, $data);
        $this->assertEquals('search@example.com', $data[0]['email']);
    }

    public function test_index_filters_by_status()
    {
        DigitalStock::factory()->create([
            'product_variant_id' => $this->variant->id,
            'status' => 'available',
        ]);

        DigitalStock::factory()->create([
            'product_variant_id' => $this->variant->id,
            'status' => 'sold',
        ]);

        $response = $this->actingAs($this->admin)
            ->getJson("/admin/stocks/variant/{$this->variant->id}?status=available");

        $response->assertStatus(200);
        
        $data = $response->json('data');
        $this->assertCount(1, $data);
        $this->assertEquals('available', $data[0]['status']);
    }

    public function test_requires_admin_authentication()
    {
        $response = $this->getJson("/admin/stocks/variant/{$this->variant->id}");
        $response->assertStatus(401); // Unauthorized for JSON requests

        $customer = User::factory()->create(['role' => 'customer']);
        $response = $this->actingAs($customer)
            ->getJson("/admin/stocks/variant/{$this->variant->id}");
        $response->assertStatus(403); // Forbidden
    }
}
