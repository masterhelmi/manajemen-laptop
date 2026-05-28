<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'photos')->latest()->get();
        return view('staff.dashboard', compact('products'));
    }
}
