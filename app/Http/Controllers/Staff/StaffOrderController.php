<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffOrderController extends Controller
{
    public function index()
    {
        $orders = DB::table('orders')
            ->join('users', 'orders.customer_id', '=', 'users.id')
            ->select(
                'orders.*',
                'users.name as account_name',
                'users.email as account_email'
            )
            ->orderByDesc('orders.id')
            ->paginate(10);

        $orderIds = $orders->pluck('id')->toArray();

        $items = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->whereIn('order_items.order_id', $orderIds)
            ->select(
                'order_items.*',
                'products.name as product_name',
                'products.main_image_path'
            )
            ->get()
            ->groupBy('order_id');

        return view('staff.orders.index', [
            'orders' => $orders,
            'items' => $items,
        ]);
    }

    public function confirm(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        if ($order->status !== 'pending') {
            return back()->with('success', 'This order has already been processed.');
        }

        $order->update([
            'status' => 'confirmed',
            'confirmed_at' => now(),
        ]);

        return back()->with('success', 'Order confirmed successfully.');
    }

    public function cancel(string $id)
    {
        return DB::transaction(function () use ($id) {
            $order = Order::lockForUpdate()->findOrFail($id);

            if ($order->status !== 'pending') {
                return back()->with('success', 'Only pending orders can be cancelled.');
            }

            foreach ($order->items as $item) {
                Product::where('id', $item->product_id)
                    ->increment('stock_quantity', $item->quantity);

                if (!empty($item->size)) {
                    ProductSize::where('product_id', $item->product_id)
                        ->where('size', $item->size)
                        ->increment('stock_quantity', $item->quantity);
                }
            }

            $order->update(['status' => 'cancelled']);

            return back()->with('success', 'Order cancelled and stock restored.');
        });
    }
}