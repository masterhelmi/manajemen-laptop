<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductPhotoFactory extends Factory
{
    protected $model = ProductPhoto::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'photo_path' => 'products/placeholder.jpg',
            'is_primary' => false,
            'position' => 0,
        ];
    }

    public function primary(): static
    {
        return $this->state(fn(array $attrs) => [
            'is_primary' => true,
            'position' => 0,
        ]);
    }
}
