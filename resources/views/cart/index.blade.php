<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart | StyleEra Thrift</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f6f7f3; color: #24352b; line-height: 1.6; }
        .container { width: min(900px, 92%); margin: 30px auto; }
        .logo { font-size: 24px; font-weight: 700; color: #285943; text-decoration: none; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 12px; overflow: hidden; }
        th, td { padding: 12px; border-bottom: 1px solid #dce3da; text-align: left; vertical-align: middle; }
        img { width: 64px; height: 80px; object-fit: cover; border-radius: 6px; }
        .button { display: inline-block; background: #285943; color: #fff; padding: 8px 14px; border: 0; border-radius: 7px; cursor: pointer; font: inherit; text-decoration: none; }
        .danger { background: #b42318; }
        .qty { width: 70px; padding: 6px; }
        .ok { padding: 14px; background: #e4edde; border-radius: 7px; }
        .err { padding: 14px; background: #fee2e2; color: #991b1b; border-radius: 7px; font-weight: 700; }
        .total { text-align: right; font-size: 20px; font-weight: 700; margin-top: 16px; }
    </style>
</head>
<body>
<div class="container">
    <p><a href="{{ route('home') }}" class="logo">StyleEra Thrift</a></p>
    <h1>My Cart</h1>

    @if (session('success'))
        <p class="ok" role="status">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p class="err" role="alert">{{ session('error') }}</p>
    @endif
    @if ($errors->any())
        <p class="err" role="alert">{{ $errors->first() }}</p>
    @endif

    @if ($items->isEmpty())
        <p>Your cart is empty.</p>
        <a href="{{ route('home') }}" class="button">Continue shopping</a>
    @else
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Size</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>
                            @if ($item->product->main_image_path && is_file(public_path($item->product->main_image_path)))
                                <img src="{{ asset($item->product->main_image_path) }}" alt="">
                            @endif
                            <a href="{{ route('product.show', $item->product_id) }}">{{ $item->product->name }}</a>
                        </td>
                        <td>{{ $item->size ?? '-' }}</td>
                        <td>${{ number_format($item->product->price, 2) }}</td>
                        <td>
                            <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input class="qty" type="number" name="quantity" min="1" max="10" value="{{ $item->quantity }}">
                                <button type="submit" class="button">Update</button>
                            </form>
                        </td>
                        <td>${{ number_format($item->product->price * $item->quantity, 2) }}</td>
                        <td>
                            <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="total">Total: ${{ number_format($total, 2) }}</p>
    @endif
</div>
</body>
</html>