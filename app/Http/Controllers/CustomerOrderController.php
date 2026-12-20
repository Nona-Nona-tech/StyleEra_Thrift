<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;

class CustomerOrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('customer_id', auth()->id())
            ->latest('id')
            ->paginate(10);

        $items = OrderItem::join('products', 'order_items.product_id', '=', 'products.id')
            ->whereIn('order_items.order_id', $orders->pluck('id'))
            ->select(
                'order_items.*',
                'products.name as product_name',
                'products.main_image_path'
            )
            ->get()
            ->groupBy('order_id');

        return view('customer.orders.index', [
            'orders' => $orders,
            'items' => $items,
        ]);
    }
}