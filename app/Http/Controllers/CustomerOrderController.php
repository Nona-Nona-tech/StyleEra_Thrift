<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class CustomerOrderController extends Controller
{
    public function index()
    {
        $orders = DB::table('orders')
            ->where('customer_id', auth()->id())
            ->orderByDesc('id')
            ->paginate(10);

        $orderIds = $orders->pluck('id')->toArray();

        $items = DB::table('order_items')
            ->join(
                'products',
                'order_items.product_id',
                '=',
                'products.id'
            )
            ->whereIn('order_items.order_id', $orderIds)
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