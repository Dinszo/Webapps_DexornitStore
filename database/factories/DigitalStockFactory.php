<?php

namespace Database\Factories;

use App\Models\DigitalStock;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DigitalStock>
 */
class DigitalStockFactory extends Factory
{
    protected $model = DigitalStock::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $accountType = fake()->randomElement(['credentials', 'license']);

        return [
            'product_variant_id' => ProductVariant::factory(),
            'account_type' => $accountType,
            'username' => $accountType === 'credentials' ? fake()->userName() : null,
            'email' => $accountType === 'credentials' ? fake()->email() : null,
            'password' => $accountType === 'credentials' ? fake()->password() : null,
            'license_code' => $accountType === 'license' ? fake()->uuid() : null,
            'notes' => fake()->optional()->sentence(),
            'status' => 'available',
            'order_item_id' => null,
        ];
    }

    /**
     * Indicate that the digital stock is reserved.
     */
    public function reserved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'reserved',
        ]);
    }

    /**
     * Indicate that the digital stock is sold.
     */
    public function sold(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'sold',
        ]);
    }

    /**
     * Indicate that the digital stock is credentials type.
     */
    public function credentials(): static
    {
        return $this->state(fn (array $attributes) => [
            'account_type' => 'credentials',
            'username' => fake()->userName(),
            'email' => fake()->email(),
            'password' => fake()->password(),
            'license_code' => null,
        ]);
    }

    /**
     * Indicate that the digital stock is license type.
     */
    public function license(): static
    {
        return $this->state(fn (array $attributes) => [
            'account_type' => 'license',
            'username' => null,
            'email' => null,
            'password' => null,
            'license_code' => fake()->uuid(),
        ]);
    }
}
