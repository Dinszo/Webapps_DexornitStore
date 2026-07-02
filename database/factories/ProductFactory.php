<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'emoji' => '📦',
            'logo_path' => null,
            'category_id' => Category::factory(),
            'short_description' => fake()->sentence(),
            'full_description' => fake()->paragraph(),
            'warranty' => fake()->sentence(),
            'terms_conditions' => fake()->paragraph(),
            'status' => true,
        ];
    }
}
