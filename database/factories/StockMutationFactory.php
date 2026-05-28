<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\StockMutation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockMutationFactory extends Factory
{
    protected $model = StockMutation::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'type' => fake()->randomElement(['in', 'out']),
            'quantity' => fake()->numberBetween(1, 20),
            'note' => fake()->sentence(),
            'user_id' => User::factory(),
        ];
    }
}
