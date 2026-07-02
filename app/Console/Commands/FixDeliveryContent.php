<?php

namespace App\Console\Commands;

use App\Models\Delivery;
use Illuminate\Console\Command;

class FixDeliveryContent extends Command
{
    protected $signature = 'delivery:fix-content {--order-number= : Fix specific order number}';
    protected $description = 'Fix incomplete delivery_content for completed orders';

    public function handle()
    {
        $orderNumber = $this->option('order-number');

        $query = Delivery::with(['order.items.digitalStocks']);

        if ($orderNumber) {
            $query->whereHas('order', function ($q) use ($orderNumber) {
                $q->where('order_number', $orderNumber);
            });
        }

        $deliveries = $query->get();

        if ($deliveries->isEmpty()) {
            $this->error('Tidak ada delivery yang ditemukan.');
            return 1;
        }

        $this->info("Ditemukan {$deliveries->count()} delivery untuk diperbaiki.");

        $fixed = 0;
        $skipped = 0;

        foreach ($deliveries as $delivery) {
            $order = $delivery->order;

            if (!$order) {
                $this->warn("Delivery ID {$delivery->id} tidak memiliki order. Skip.");
                $skipped++;
                continue;
            }

            $this->info("Memperbaiki order {$order->order_number}...");

            try {
                $newDeliveryContent = $this->rebuildDeliveryContent($order);

                $delivery->delivery_content = $newDeliveryContent;
                $delivery->save();

                $this->info("✓ Order {$order->order_number} berhasil diperbaiki.");
                $fixed++;
            } catch (\Exception $e) {
                $this->error("✗ Order {$order->order_number} gagal: {$e->getMessage()}");
                $skipped++;
            }
        }

        $this->info("\n=== Selesai ===");
        $this->info("Berhasil diperbaiki: {$fixed}");
        $this->info("Dilewati: {$skipped}");

        return 0;
    }

    private function rebuildDeliveryContent($order): array
    {
        $deliveryContent = [];

        foreach ($order->items as $orderItem) {
            $digitalStocks = $orderItem->digitalStocks()
                ->whereIn('status', ['reserved', 'sold'])
                ->get();

            $stockItems = [];

            foreach ($digitalStocks as $stock) {
                $stockItems[] = [
                    'id' => $stock->id,
                    'account_type' => $stock->account_type,
                    'email' => $stock->email,
                    'username' => $stock->username,
                    'password' => $stock->password,
                    'license_code' => $stock->license_code,
                    'notes' => $stock->notes,
                ];
            }

            $deliveryContent[] = [
                'order_item_id' => $orderItem->id,
                'product_name' => $orderItem->product_name,
                'variant_name' => $orderItem->variant_name,
                'quantity' => $orderItem->quantity,
                'digital_stocks' => $stockItems,
            ];
        }

        return $deliveryContent;
    }
}
