<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Product;

class StockController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'photos')->latest()->get();

        $products->transform(function ($product) {
            $primary = $product->photos->firstWhere('is_primary', true) ?? $product->photos->first();
            $product->primary_photo_url = $primary?->url();
            $product->photos_list = $product->photos->map(fn($p) => [
                'url' => $p->url(),
                'download_url' => route('photos.download', $p),
                'is_primary' => $p->is_primary,
            ]);
            return $product;
        });

        return response()->json($products);
    }
}
