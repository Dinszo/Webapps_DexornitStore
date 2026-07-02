<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DigitalStock;
use App\Models\ProductVariant;

class DigitalStockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all product variants
        $variants = ProductVariant::with('product')->get();

        foreach ($variants as $variant) {
            $productName = $variant->product->name;
            $variantName = $variant->variant_name;

            // Tentukan jumlah stock berdasarkan product type
            $stockCount = $this->getStockCount($productName, $variantName);

            // Generate dummy stock
            for ($i = 1; $i <= $stockCount; $i++) {
                $this->createStock($variant, $productName, $i);
            }
        }

        $this->command->info('✅ Digital stock seeded successfully!');
    }

    /**
     * Determine stock count based on product type
     */
    private function getStockCount(string $productName, string $variantName): int
    {
        // Untuk demo, kita buat stock berbeda-beda
        if (str_contains($productName, 'Netflix')) {
            return str_contains($variantName, 'Private') ? 3 : 10;
        }

        if (str_contains($productName, 'Spotify')) {
            return 15;
        }

        if (str_contains($productName, 'YouTube')) {
            return 12;
        }

        if (str_contains($productName, 'Canva')) {
            return 20;
        }

        if (str_contains($productName, 'ChatGPT')) {
            return 5;
        }

        if (str_contains($productName, 'Adobe')) {
            return 3;
        }

        // Gaming products (no physical stock needed, tapi buat dummy)
        if (str_contains($productName, 'ML') || str_contains($productName, 'Valorant')) {
            return 0; // Gaming top-up tidak perlu stock (on-demand)
        }

        return 10; // Default
    }

    /**
     * Create digital stock based on product type
     */
    private function createStock(ProductVariant $variant, string $productName, int $index): void
    {
        $data = $this->generateStockData($productName, $variant->variant_name, $index);

        DigitalStock::create([
            'product_variant_id' => $variant->id,
            'account_type' => $data['account_type'],
            'username' => $data['username'] ?? null,
            'email' => $data['email'] ?? null,
            'password' => $data['password'] ?? null,
            'license_code' => $data['license_code'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => 'available',
            'order_item_id' => null,
        ]);
    }

    /**
     * Generate stock data based on product type
     */
    private function generateStockData(string $productName, string $variantName, int $index): array
    {
        // Netflix - Credentials type
        if (str_contains($productName, 'Netflix')) {
            return [
                'account_type' => 'credentials',
                'email' => "netflix{$index}@dummy.com",
                'password' => 'Pass' . rand(1000, 9999),
                'notes' => str_contains($variantName, 'Private') 
                    ? 'Private account - Full access' 
                    : 'Shared account - Profile slot ' . (($index % 4) + 1),
            ];
        }

        // Spotify - Credentials type
        if (str_contains($productName, 'Spotify')) {
            return [
                'account_type' => 'credentials',
                'email' => "spotify{$index}@dummy.com",
                'password' => 'Spotify' . rand(100, 999),
                'notes' => str_contains($variantName, 'Family') 
                    ? 'Family plan - 1 slot available' 
                    : 'Individual account',
            ];
        }

        // YouTube Premium - Credentials type
        if (str_contains($productName, 'YouTube')) {
            return [
                'account_type' => 'credentials',
                'email' => "ytpremium{$index}@dummy.com",
                'password' => 'YT' . rand(1000, 9999),
                'notes' => 'YouTube Premium + YouTube Music included',
            ];
        }

        // Canva Pro - Credentials (team invite)
        if (str_contains($productName, 'Canva')) {
            return [
                'account_type' => 'credentials',
                'email' => "canva{$index}@dummy.com",
                'password' => 'Design' . rand(100, 999),
                'notes' => 'Team invite link will be sent after purchase',
            ];
        }

        // ChatGPT Plus - Credentials
        if (str_contains($productName, 'ChatGPT')) {
            return [
                'account_type' => 'credentials',
                'email' => "chatgpt{$index}@dummy.com",
                'password' => 'GPT' . rand(1000, 9999),
                'notes' => 'GPT-4 access included. Do not change password.',
            ];
        }

        // Adobe Creative Cloud - License type
        if (str_contains($productName, 'Adobe')) {
            return [
                'account_type' => 'license',
                'license_code' => 'ADOBE-' . strtoupper(substr(md5($index . time()), 0, 16)),
                'notes' => 'All Apps license. Activate at adobe.com/activate',
            ];
        }

        // Default credentials type
        return [
            'account_type' => 'credentials',
            'email' => "user{$index}@dummy.com",
            'password' => 'Pass' . rand(1000, 9999),
            'notes' => 'Dummy account for testing',
        ];
    }
}
