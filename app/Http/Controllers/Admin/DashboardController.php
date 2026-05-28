<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $available = Product::where('status', 'available')->count();
        $booked = Product::where('status', 'booked')->count();
        $sold = Product::where('status', 'sold')->count();
        $totalStock = Product::sum('stock');
        $recentOrders = Order::with('product')->latest()->take(5)->get();
        $recentProducts = Product::with('category')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts', 'available', 'booked', 'sold',
            'totalStock', 'recentOrders', 'recentProducts',
        ));
    }
}
