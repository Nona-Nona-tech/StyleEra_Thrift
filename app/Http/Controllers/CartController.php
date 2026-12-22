<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $items = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->orderBy('id')
            ->get();

        $total = $items->sum(fn ($item) => $item->product->price * $item->quantity);

        $previous = url()->previous();
        $previousPath = rtrim((string) parse_url($previous, PHP_URL_PATH), '/');
        $cartPath = rtrim((string) parse_url(route('cart.index'), PHP_URL_PATH), '/');

        if ($previousPath !== $cartPath) {
            session(['cart_back_url' => $previous]);
        }

        $backUrl = session('cart_back_url', route('home'));

        return view('cart.index', compact('items', 'total', 'backUrl'));
    }

    public function store(Request $request, int $productId)
    {
        $product = DB::table('products')->where('id', $productId)->first();
        abort_if($product === null, 404);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'size' => ['nullable', 'string', 'max:20'],
        ]);

        $stock = $this->stockFor($product, $validated['size'] ?? null);

        if ($stock['error'] !== null) {
            return back()->withInput()->with('error', $stock['error']);
        }

        $item = CartItem::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('size', $stock['size'])
            ->first();

        $newQuantity = ($item?->quantity ?? 0) + (int) $validated['quantity'];

        if ($newQuantity > 10) {
            return back()->with('error', 'You can have at most 10 of the same item in your cart.');
        }

        if ($newQuantity > $stock['available']) {
            return back()->with('error', 'Sorry, only ' . $stock['available'] . ' item(s) are available for ' . $stock['label'] . '.');
        }

        if ($item) {
            $item->update(['quantity' => $newQuantity]);
        } else {
            CartItem::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'size' => $stock['size'],
                'quantity' => $newQuantity,
            ]);
        }

        return redirect()
        ->to(route('product.show', $productId) . '#order')
        ->with('order_success', 'Item added to your cart.');
    }

    public function update(Request $request, int $id)
    {
        $item = CartItem::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $product = DB::table('products')->where('id', $item->product_id)->first();
        $stock = $this->stockFor($product, $item->size);

        if ($stock['error'] !== null) {
            return redirect()->route('cart.index')->with('error', $stock['error']);
        }

        if ((int) $validated['quantity'] > $stock['available']) {
            return redirect()->route('cart.index')
                ->with('error', 'Sorry, only ' . $stock['available'] . ' item(s) are available for ' . $stock['label'] . '.');
        }

        $item->update(['quantity' => (int) $validated['quantity']]);

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function destroy(int $id)
    {
        CartItem::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail()
            ->delete();

        return redirect()->route('cart.index')->with('success', 'Item removed from your cart.');
    }

    private function stockFor(object $product, ?string $size): array
    {
        $hasSizes = DB::table('product_sizes')
            ->where('product_id', $product->id)
            ->exists();

        if (! $hasSizes) {
            return [
                'error' => null,
                'size' => null,
                'available' => (int) $product->stock_quantity,
                'label' => 'this product',
            ];
        }

        if ($size === null) {
            return ['error' => 'Please choose a size.', 'size' => null, 'available' => 0, 'label' => ''];
        }

        $row = DB::table('product_sizes')
            ->where('product_id', $product->id)
            ->where('size', $size)
            ->first();

        if ($row === null) {
            return ['error' => 'This size is not available for this product.', 'size' => $size, 'available' => 0, 'label' => ''];
        }

        return [
            'error' => null,
            'size' => $size,
            'available' => (int) $row->stock_quantity,
            'label' => 'size ' . $size,
        ];
    }
}