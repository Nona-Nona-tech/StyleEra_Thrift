<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request, string $productId)
    {
        $product = DB::table('products')->where('id', $productId)->first();

        abort_if($product === null, 404);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'size' => ['nullable', 'string', 'max:20'],
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'delivery_address' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $quantity = (int) $validated['quantity'];
        $size = $validated['size'] ?? null;

        $hasSizes = DB::table('product_sizes')
            ->where('product_id', $product->id)
            ->exists();

        if ($hasSizes) {
            if ($size === null) {
                return back()->withInput()->with('error', 'Please choose a size.');
            }

            $sizeRow = DB::table('product_sizes')
                ->where('product_id', $product->id)
                ->where('size', $size)
                ->first();

            if ($sizeRow === null) {
                return back()->withInput()->with('error', 'This size is not available for this product.');
            }

            $available = (int) $sizeRow->stock_quantity;
            $label = 'size ' . $size;
        } else {
            $size = null;
            $available = (int) $product->stock_quantity;
            $label = 'this product';
        }

        if ($quantity > $available) {
            return back()
                ->withInput()
                ->with('error', 'Sorry, only ' . $available . ' item(s) are available for ' . $label . '.');
        }

        $totalAmount = $product->price * $quantity;

        $orderId = DB::transaction(function () use ($product, $quantity, $totalAmount, $validated, $hasSizes, $size) {
            if ($hasSizes) {
                $updated = DB::table('product_sizes')
                    ->where('product_id', $product->id)
                    ->where('size', $size)
                    ->where('stock_quantity', '>=', $quantity)
                    ->decrement('stock_quantity', $quantity);

                if ($updated === 0) {
                    return null;
                }

                DB::table('products')
                    ->where('id', $product->id)
                    ->decrement('stock_quantity', $quantity);
            } else {
                $updated = DB::table('products')
                    ->where('id', $product->id)
                    ->where('stock_quantity', '>=', $quantity)
                    ->decrement('stock_quantity', $quantity);

                if ($updated === 0) {
                    return null;
                }
            }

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
                'size' => $size,
                'quantity' => $quantity,
                'price' => $product->price,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $orderId;
        });

        if ($orderId === null) {
            return back()
                ->withInput()
                ->with('error', 'Sorry, this item is no longer available in the requested quantity.');
        }

        return redirect()
            ->to(route('product.show', $product->id) . '#order')
            ->with('order_success', 'Your order has been placed. Our staff will review it soon.');
    }
}