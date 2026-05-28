<?php

use App\Models\Category;
use App\Models\Product;

it('has fillable attributes', function () {
    $product = new Product();

    expect($product->getFillable())->toContain('brand', 'model', 'price', 'stock', 'status');
});

it('belongs to a category', function () {
    $category = Category::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id]);

    expect($product->category)->not->toBeNull();
    expect($product->category->id)->toBe($category->id);
});

it('can scope available products', function () {
    Product::factory()->create(['status' => 'available']);
    Product::factory()->create(['status' => 'sold']);

    $available = Product::available()->get();

    expect($available)->toHaveCount(1);
});

it('has slug generated on create', function () {
    $product = Product::factory()->create([
        'brand' => 'Test',
        'model' => 'X1',
    ]);

    expect($product->slug)->toBe('test-x1');
});
