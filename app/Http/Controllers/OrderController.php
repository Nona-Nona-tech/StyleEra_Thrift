<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request, string $productId)
    {
        $product = DB::table('products')
            ->where('id', $productId)
            ->first();

        abort_if($product === null, 404);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'delivery_address' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $quantity = (int) $validated['quantity'];
        $totalAmount = $product->price * $quantity;

        $orderId = DB::table('orders')->insertGetId([
            'customer_id' => auth()->id(),
            'status' => 'pending',
            'total_amount' => $totalAmount,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'delivery_address' => $validated['delivery_address'],
            'notes' => $validated['notes'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('order_items')->insert([
            'order_id' => $orderId,
            'product_id' => $product->id,
            'quantity' => $quantity,
            'price' => $product->price,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('product.show', $product->id)
            ->with(
                'success',
                'Your order has been placed. Our staff will review it soon.'
            );
    }
}