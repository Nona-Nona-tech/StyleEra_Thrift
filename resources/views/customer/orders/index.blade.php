<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders | Styleera Thrift</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f6f0;
            color: #293426;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 18px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border: 1px solid  #365f7d;
            border-radius: 20px;
            background: #365f7d;
            color:  #ffffff;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            
        }
        .back-link:hover {
            background: #294b65;
            color: #ffffff;
        }

        .order-card {
            margin: 20px 0;
            padding: 22px;
            border: 1px solid #dce3d6;
            border-radius: 12px;
            background: white;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
        }

        h2 {
            margin: 0;
        }

        .meta {
            margin-top: 5px;
            color: #667060;
            font-size: 14px;
        }

        .status {
            padding: 5px 12px;
            border-radius: 20px;
            background: #edf0e9;
            font-size: 14px;
        }

        .status-pending {
            background: #fff0c2;
            color: #795700;
        }
        

        .status-confirmed {
            background: #dff0dc;
            color: #285b22;
        }
        

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }
        

        .items {
            margin-top: 18px;
            border-top: 1px solid #e3e9df;
        }

        .item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 16px 0;
        }

        .item-image {
            width: 75px;
            height: 85px;
            flex-shrink: 0;
            overflow: hidden;
            border-radius: 8px;
            background: #e7ebe2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .address {
            overflow-wrap: anywhere;
            white-space: pre-line;
        }

        .pagination {
            margin: 24px 0;
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .pagination a, .pagination span {
            padding: 8px 12px;
            border: 1px solid #dce4eb;
            border-radius: 8px;
            background: #ffffff;
            color: #24352b;
            font-size: 14px;
            text-decoration: none;
        }
        .pagination .active {
            background: #365f7d;
            color: #ffffff;
            border-color: #365f7d;
        }

        @media (max-width: 600px) {
            .order-header {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <main class="container">
        <a href="{{ url('/') }}" class="back-link">Back to shop</a>

        <h1>My Orders</h1>
        <p>View your orders and their current status.</p>

        @forelse ($orders as $order)
            <article class="order-card">
                <header class="order-header">
                    <div>
                        <h2>Order #{{ $order->id }}</h2>

                        <p class="meta">
                            Placed on
                            {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}
                        </p>
                    </div>

                    <span class="status status-{{ $order->status }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </header>

                <p>
                    <strong>Total:</strong>
                    ${{ number_format($order->total_amount, 2) }}
                </p>

                <p>
                    <strong>Recipient:</strong>
                    {{ $order->customer_name }}
                </p>

                <p>
                    <strong>Phone:</strong>
                    {{ $order->customer_phone }}
                </p>

                <div>
                    <strong>Delivery address:</strong>
                    <div class="address">{{ $order->delivery_address }}</div>
                </div>

                @if ($order->notes)
                    <p>
                        <strong>Notes:</strong>
                        {{ $order->notes }}
                    </p>
                @endif

                <div class="items">
                    @php
                        $orderItems = $items->get($order->id, collect());
                    @endphp

                    @forelse ($orderItems as $item)
                        <div class="item">
                            <div class="item-image">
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

                                @if (!empty($item->size))
                                    Size: {{ $item->size }}<br>
                                @endif

                                Quantity: {{ $item->quantity }}<br>

                                Item price:
                                ${{ number_format($item->price, 2) }}<br>

                                Item total:
                                ${{ number_format($item->price * $item->quantity, 2) }}
                            </div>
                        </div>
                    @empty
                        <p>No order items found.</p>
                    @endforelse
                </div>
            </article>
        @empty
            <div class="order-card">
                You have not placed any orders yet.
            </div>
        @endforelse

        @if ($orders->hasPages())
            <div class="pagination">
                @if ($orders->onFirstPage())
                    <span>&laquo; Previous</span>
                @else
                    <a href="{{ $orders->previousPageUrl() }}">&laquo; Previous</a>
                @endif

                @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                    @if ($page == $orders->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($orders->hasMorePages())
                    <a href="{{ $orders->nextPageUrl() }}">Next &raquo;</a>
                @else
                    <span>Next &raquo;</span>
                @endif
            </div>
        @endif
    </main>
</body>
</html>
