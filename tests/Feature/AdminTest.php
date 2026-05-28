<?php

use App\Models\Category;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
});

it('prevents guest access to admin pages', function () {
    $response = $this->get('/admin');

    $response->assertRedirect('/login');
});

it('allows admin to view dashboard', function () {
    $response = $this->actingAs($this->admin)->get('/admin');

    $response->assertStatus(200);
    $response->assertSee('Dashboard');
});

it('allows admin to view products page', function () {
    $response = $this->actingAs($this->admin)->get('/admin/products');

    $response->assertStatus(200);
});

it('allows admin to create a product', function () {
    $category = Category::factory()->create();

    $response = $this->actingAs($this->admin)->post('/admin/products', [
        'category_id' => $category->id,
        'brand' => 'TestBrand',
        'model' => 'TestModel',
        'processor' => 'Intel i5',
        'ram' => '8GB',
        'storage' => '512GB SSD',
        'display' => '15.6" FHD',
        'price' => 10000000,
        'stock' => 5,
        'status' => 'available',
    ]);

    $response->assertRedirect('/admin/products');
    $this->assertDatabaseHas('products', ['brand' => 'TestBrand']);
});
