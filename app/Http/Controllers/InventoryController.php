<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $query = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                'products.id',
                'products.name',
                'products.size',
                'products.color',
                'products.stock_quantity',
                'categories.name as category_name'
            );

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('products.name', 'like', '%' . $search . '%')
                    ->orWhere('products.color', 'like', '%' . $search . '%')
                    ->orWhere('categories.name', 'like', '%' . $search . '%');
            });
        }

        $products = $query
            ->orderBy('products.name')
            ->paginate(10)
            ->withQueryString();

        $sizesByProduct = DB::table('product_sizes')
            ->whereIn('product_id', $products->pluck('id'))
            ->orderBy('id')
            ->get()
            ->groupBy('product_id');

        $routePrefix = $request->routeIs('admin.*') ? 'admin' : 'staff';

        return view('inventory.index', [
            'products' => $products,
            'search' => $search,
            'routePrefix' => $routePrefix,
            'sizesByProduct' => $sizesByProduct,
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $hasSizes = DB::table('product_sizes')
            ->where('product_id', $product->id)
            ->exists();

        if ($hasSizes) {
            return back()->with('error', 'This product has sizes. Use "Manage sizes" to change its stock.');
        }

        $validated = $request->validate([
            'stock_quantity' => ['required', 'integer', 'min:0'],
        ]);

        $product->update([
            'stock_quantity' => $validated['stock_quantity'],
        ]);

        return back()->with('success', 'Stock updated successfully.');
    }

    public function sizes(Request $request, Product $product)
    {
        $sizes = DB::table('product_sizes')
            ->where('product_id', $product->id)
            ->orderBy('id')
            ->get();

        $routePrefix = $request->routeIs('admin.*') ? 'admin' : 'staff';

        return view('inventory.sizes', [
            'product' => $product,
            'sizes' => $sizes,
            'routePrefix' => $routePrefix,
        ]);
    }

    public function updateSizes(Request $request, Product $product)
    {
        $validated = $request->validate([
            'sizes' => ['required', 'array', 'min:1', 'max:10'],
            'sizes.*.size' => ['required', 'string', 'max:20'],
            'sizes.*.stock_quantity' => ['required', 'integer', 'min:0', 'max:100000'],
        ]);

        $rows = [];

        foreach ($validated['sizes'] as $row) {
            $name = strtoupper(trim($row['size']));

            if ($name === '') {
                continue;
            }

            $rows[$name] = (int) $row['stock_quantity'];
        }

        if ($rows === []) {
            return back()->withInput()->with('error', 'Please enter at least one size.');
        }

        DB::transaction(function () use ($product, $rows) {
            DB::table('product_sizes')->where('product_id', $product->id)->delete();

            foreach ($rows as $name => $stock) {
                DB::table('product_sizes')->insert([
                    'product_id' => $product->id,
                    'size' => $name,
                    'stock_quantity' => $stock,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('products')
                ->where('id', $product->id)
                ->update([
                    'stock_quantity' => array_sum($rows),
                    'updated_at' => now(),
                ]);
        });

        return back()->with('success', 'Sizes and stock updated successfully.');
    }
}