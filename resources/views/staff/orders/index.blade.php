<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Orders | StyleEra Thrift</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px;
            background: #f6f7f3;
            color: #24352b;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        .container {
            max-width: 1000px;
            margin: 20px auto;
        }

        .navigation {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .navigation form {
            margin: 0;
        }

        .button {
            display: inline-block;
            padding: 9px 16px;
            border: 1px solid #365f7d;
            border-radius: 9px;
            background: #365f7d;
            color: white;
            font: inherit;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }

        .button:hover {
            background: #294b65;
        }

        .logout {
            background: white;
            border-color: #b42318;
            color: #b42318;
        }

        .logout:hover {
            background: #fef3f2;
        }

        .page-heading {
            margin-top: 24px;
            padding: 24px;
            border: 1px solid #dce4eb;
            border-top: 4px solid #4a7fa7;
            border-radius: 14px;
            background: white;
        }

        h1 {
            margin: 0 0 8px;
            color: #365f7d;
        }

        .order-success {
            margin-top: 20px;
            padding: 14px;
            border-radius: 9px;
            background: #e4edde;
            color: #285943;
        }

        .order-item {
            margin-top: 20px;
            padding: 24px;
            border: 1px solid #dce4eb;
            border-radius: 14px;
            background: white;
        }

        .order-meta {
            margin: 0 0 10px;
            color: #596653;
            font-size: 14px;
        }

        .order-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            background: #e8f0f7;
            color: #365f7d;
            font-size: 13px;
        }

        .order-status.pending {
            background: #fff7e0;
            color: #8a5b00;
        }

        .order-status.confirmed {
            background: #e4edde;
            color: #285943;
        }

        .confirm-form {
            margin-top: 16px;
        }
        .order-items {
           margin-top: 18px;
           padding-top: 16px;
           border-top: 1px solid #e3e9ef;
        }

        .order-item-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 0;
        }

        .order-item-image {
            flex-shrink: 0;
            width: 70px;
            height: 70px;
            border-radius: 10px;
            overflow: hidden;
            background: #e7ebe2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #596653;
        }
        .order-item-image img {
             width: 100%;
             height: 100%;
             object-fit: cover;
        }

        @media (max-width: 600px) {
    .order-item-row {
        align-items: flex-start;
    }
        }

        .confirm-form button {
            border: 0;
            font: inherit;
            cursor: pointer;
        }

        .order-pagination {
            margin-top: 24px;
        }

        .order-pagination a {
            color: #365f7d;
        }

        @media (max-width: 600px) {
            body {
                padding: 16px;
            }

            .order-item {
                padding: 18px;
            }
        }
    </style>
</head>

<body>
    <main class="container">
        <nav class="navigation" aria-label="Account navigation">
            <a href="{{ route('staff.dashboard') }}" class="button">
                Staff Dashboard
            </a>

            <a href="{{ route('home') }}" class="button">
                Browse Store
            </a>

            <a href="{{ route('profile.edit') }}" class="button">
                My Profile
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="button logout">
                    Logout
                </button>
            </form>
        </nav>

        <section class="page-heading">
            <h1>Customer Orders</h1>

            <p>
                Review customer orders and confirm pending orders.
            </p>
        </section>

        @if (session('success'))
            <p class="order-success" role="status">
                {{ session('success') }}
            </p>
        @endif

        @if ($orders->isEmpty())
            <section class="order-item">
                <p>
                    No customer orders yet.
                </p>
            </section>
        @else
            @foreach ($orders as $order)
                <section class="order-item">
                    <p class="order-meta">
                        Order #{{ $order->id }} ·
                        {{ \Illuminate\Support\Carbon::parse($order->created_at)->format('d M Y') }}
                    </p>

                    <h2>
                        ${{ number_format($order->total_amount, 2) }}
                    </h2>

                    <p class="order-meta">
                        Customer: <strong>{{ $order->customer_name }}</strong><br>
                        Phone: {{ $order->customer_phone }}<br>
                        Delivery address: {{ $order->delivery_address }}
                    </p>

                <div class="order-items">
                    @php($orderItems = $items->get($order->id, collect()))
                    @forelse ($orderItems as $item)
                        <div class="order-item-row">
                             <div class="order-item-image">
                                 @if ($item->main_image_path && is_file(public_path($item->main_image_path)))
                                    <img
                                        src="{{ asset($item->main_image_path) }}"
                                        alt="{{ $item->product_name }}"
                                    >
                                @else
                                    <span>No photo</span>
                                @endif
                            </div>

                        <div>
                            <strong>{{ $item->product_name }}</strong><br>
                            Quantity: {{ $item->quantity }}<br>
                            Item price: ${{ number_format($item->price, 2) }}<br>
                            Item total: ${{ number_format($item->price * $item->quantity, 2) }}
                        </div>
                    </div>
                @empty
                    <p class="order-meta">
                        No order items found.
                    </p>
                @endforelse
            </div>

                    <span class="order-status {{ $order->status }}">
                        {{ ucfirst($order->status) }}
                    </span>

                    @if ($order->status === 'pending')
                        <form
                            method="POST"
                            action="{{ route('staff.orders.confirm', $order->id) }}"
                            class="confirm-form"
                        >
                            @csrf
                            @method('PUT')

                            <button type="submit" class="button">
                                Confirm Order
                            </button>
                        </form>
                    @elseif ($order->confirmed_at)
                        <p class="order-meta">
                            Confirmed on
                            {{ \Illuminate\Support\Carbon::parse($order->confirmed_at)->format('d M Y') }}
                        </p>
                    @endif
                </section>
            @endforeach

            <div class="order-pagination">
                {{ $orders->links() }}
            </div>
        @endif
    </main>
</body>
</html>