<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $brands = ['ASUS', 'ACER', 'Lenovo', 'HP', 'Dell', 'Apple', 'MSI', 'Samsung'];
        $brand = fake()->randomElement($brands);
        $model = strtoupper(fake()->bothify('??-####?'));

        return [
            'category_id' => Category::factory(),
            'brand' => $brand,
            'model' => $model,
            'processor' => fake()->randomElement(['Intel Core i3-1215U', 'Intel Core i5-1340P', 'Intel Core i7-13700H', 'AMD Ryzen 5 7530U', 'AMD Ryzen 7 7840H', 'Apple M3']),
            'ram' => fake()->randomElement(['8GB DDR5', '16GB DDR5', '32GB DDR5']),
            'storage' => fake()->randomElement(['256GB SSD', '512GB SSD', '1TB SSD', '2TB SSD']),
            'display' => fake()->randomElement(['14" FHD IPS', '15.6" FHD IPS', '16" 2.5K IPS', '13.3" Retina']),
            'price' => fake()->randomFloat(2, 5000000, 35000000),
            'stock' => fake()->numberBetween(0, 10),
            'status' => fake()->randomElement(['available', 'available', 'available', 'booked', 'sold']),
            'description' => fake()->paragraphs(2, true),
        ];
    }
}
