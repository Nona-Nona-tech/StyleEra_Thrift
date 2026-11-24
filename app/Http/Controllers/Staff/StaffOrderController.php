<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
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

        return view('staff.orders.index', [
            'orders' => $orders,
            'items' => $items,
        ]);
    }

    public function confirm(Request $request, string $id)
    {
        $order = DB::table('orders')
            ->where('id', $id)
            ->first();

        abort_if($order === null, 404);

        if ($order->status !== 'pending') {
            return back()->with(
                'success',
                'This order has already been processed.'
            );
        }

        DB::table('orders')
            ->where('id', $id)
            ->update([
                'status' => 'confirmed',
                'confirmed_at' => now(),
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'Order confirmed successfully.'
        );
    }
}