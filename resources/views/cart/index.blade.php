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

        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin: 20px 0 24px;
        }
        .cart-header h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 800;
            color: #24352b;
        }
        .cart-nav-buttons {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .nav-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            color: #24352b;
            border: 1px solid #dce3da;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 2px 5px rgba(36, 53, 43, 0.04);
            transition: all 0.2s ease;
        }
        .nav-pill:hover {
            border-color: #285943;
            color: #285943;
            background: #fbfcfa;
            box-shadow: 0 4px 8px rgba(40, 89, 67, 0.08);
        }
        .nav-pill svg {
            width: 14px;
            height: 14px;
            transition: transform 0.2s ease;
        }
        .nav-pill:first-child:hover svg {
            transform: translateX(-3px);
        }
    </style>
</head>
<body>
<div class="container">
    <p><a href="{{ route('home') }}" class="logo">StyleEra Thrift</a></p>

    <div class="cart-header">
        <h1>My Cart</h1>
        <div class="cart-nav-buttons">
            <a href="{{$backUrl}}" class="nav-pill">
                Back
            </a>
            <a href="{{ route('home') }}" class="nav-pill">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m3 10.5 9-7.5 9 7.5M5 9.5V20h14V9.5" />
                </svg>
                Continue shopping
            </a>
        </div>
    </div>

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