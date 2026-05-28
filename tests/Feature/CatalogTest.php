<?php

use App\Models\Category;
use App\Models\Product;

beforeEach(function () {
    $category = Category::factory()->create();
    Product::factory(3)->create(['category_id' => $category->id]);
});

it('shows the catalog page', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('Karya Notebook Komputer');
});

it('shows product detail page', function () {
    $product = Product::first();

    $response = $this->get("/product/{$product->slug}");

    $response->assertStatus(200);
    $response->assertSee($product->brand);
    $response->assertSee($product->model);
});

it('can filter products by category', function () {
    $category = Category::first();

    $response = $this->get('/?category=' . $category->id);

    $response->assertStatus(200);
});

it('can search products', function () {
    $product = Product::first();

    $response = $this->get('/?search=' . $product->brand);

    $response->assertStatus(200);
    $response->assertSee($product->brand);
});
