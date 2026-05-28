<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['product', 'user'])->latest()->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,booked,sold,cancelled',
        ]);

        $oldStatus = $order->status;
        $order->update($validated);

        if ($validated['status'] === 'sold' && $oldStatus !== 'sold') {
            $product = $order->product;
            $product->decrement('stock');
            if ($product->stock <= 0) {
                $product->update(['status' => 'sold']);
            }
        }

        return redirect()->route('admin.orders.index')->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
