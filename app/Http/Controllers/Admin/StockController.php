<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMutation;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $mutations = StockMutation::with(['product', 'user'])->latest()->paginate(20);
        $products = Product::all();
        return view('admin.stock.index', compact('mutations', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($validated['type'] === 'out' && $product->stock < $validated['quantity']) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $validated['user_id'] = $request->user()->id;

        StockMutation::create($validated);

        $product->increment('stock', $validated['type'] === 'in' ? $validated['quantity'] : -$validated['quantity']);
        $product->update(['status' => $product->stock > 0 ? 'available' : 'sold']);

        return redirect()->route('admin.stock.index')->with('success', 'Mutasi stok berhasil dicatat.');
    }
}
