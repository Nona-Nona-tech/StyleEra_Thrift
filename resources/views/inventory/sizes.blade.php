<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage sizes | StyleEra Thrift</title>

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --bg: #f6f7f3;
            --blue: #4A7FA7;
            --blue-soft: #e8f0f7;
            --blue-dark: #365f7d;
            --blue-hover: #294b65;
            --text: #24352b;
            --muted: #526577;
            --line: #dce4eb;
            --amber: #855510;
            --amber-soft: #fef3c7;
            --green: #166534;
            --green-soft: #dcfce7;
            --red: #991b1b;
            --red-soft: #fee2e2;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 264px;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            background: var(--blue);
            color: #ffffff;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 26px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #ffffff;
            color: var(--blue-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
        }

        .brand-name {
            font-weight: 700;
            line-height: 1.2;
        }

        .menu {
            padding: 22px 18px;
            display: grid;
            gap: 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 12px 16px;
            border: 0;
            border-radius: 12px;
            background: none;
            color: #ffffff;
            font: inherit;
            font-size: 15px;
            text-align: left;
            cursor: pointer;
        }
        .nav-item svg{
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .nav-item:hover {
            background: var(--blue-dark);
        }

        .nav-item.active {
            background: var(--blue-hover);
            font-weight: 700;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            display: grid;
            gap: 8px;
        }

        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            padding: 22px 32px;
        }

        .topbar h1 {
            margin: 0;
            font-size: 24px;
            color: var(--blue-dark);
        }

        .content {
            padding: 0 32px 40px;
        }

        .card {
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 3px 10px rgba(54, 95, 125, 0.05);
        }

        .page-title {
            margin: 0 0 18px;
            font-size: 22px;
            color: var(--blue-dark);
        }

        .alert {
            margin-bottom: 18px;
            padding: 12px 16px;
            border-radius: 12px;
            background: var(--green-soft);
            color: var(--green);
            font-weight: 700;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
        }

        .search-input {
            flex: 1;
            max-width: 420px;
            padding: 10px 14px;
            border: 1px solid var(--line);
            border-radius: 10px;
            font: inherit;
        }

        .button {
            padding: 10px 18px;
            border: 0;
            border-radius: 10px;
            background: var(--blue);
            color: #ffffff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .button:hover {
            background: var(--blue-dark);
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th,
        td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: var(--blue-soft);
            color: var(--blue-dark);
            font-size: 14px;
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .badge-in {
            background: var(--green-soft);
            color: var(--green);
        }

        .badge-low {
            background: var(--amber-soft);
            color: var(--amber);
        }

        .badge-out {
            background: var(--red-soft);
            color: var(--red);
        }

        .stock-form {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .stock-input {
            width: 100px;
            padding: 8px 10px;
            border: 1px solid var(--line);
            border-radius: 8px;
            font: inherit;
        }

        .save-button {
            padding: 8px 14px;
            border: 0;
            border-radius: 8px;
            background: var(--blue-dark);
            color: #ffffff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .empty {
            padding: 30px;
            text-align: center;
            color: var(--muted);
        }

        .pagination {
            margin-top: 18px;
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #ffffff;
            font-size: 14px;
        }

        .pagination .active {
            background: var(--blue-dark);
            color: #ffffff;
            border-color: var(--blue-dark);
        }

        @media (max-width: 900px) {
            .sidebar {
                display: none;
            }

            .topbar,
            .content {
                padding-left: 16px;
                padding-right: 16px;
            }
        }
        a.save-button { display: inline-block; }
        .size-row { display: flex; gap: 10px; align-items: center; margin-bottom: 10px; }
        .size-row input { padding: 8px 10px; border: 1px solid var(--line); border-radius: 8px; font: inherit; }
        .ghost-button { padding: 8px 14px; border: 1px solid var(--blue); border-radius: 8px; background: #fff; color: var(--blue-dark); font: inherit; font-weight: 700; cursor: pointer; }
        .error-box { margin-bottom: 18px; padding: 12px 16px; border-radius: 12px; background: var(--red-soft); color: var(--red); font-weight: 700; }
    </style>
</head>

<body>
@php
    $icons = [
        'home' => 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10',
        'box' => 'M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3zM12 12l8-4.5M12 12v9M12 12L4 7.5',
        'shop' => 'M3 9l1.5-5h15L21 9M3 9v11h18V9M3 9c0 2 4 2 4.5 0 .5 2 4 2 4.5 0 .5 2 4 2 4.5 0 .5 2 4.5 2 4.5 0',
        'logout' => 'M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10',
    ];

    $rows = old('sizes');

    if ($rows === null) {
        $rows = $sizes->isNotEmpty()
            ? $sizes->map(fn ($s) => ['size' => $s->size, 'stock_quantity' => $s->stock_quantity])->all()
            : [
                ['size' => 'S', 'stock_quantity' => 0],
                ['size' => 'M', 'stock_quantity' => 0],
                ['size' => 'L', 'stock_quantity' => 0],
            ];
    }
@endphp

<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">S</div>
            <div class="brand-name">StyleEra<br>Thrift</div>
        </div>

        <nav class="menu">
            <a href="{{ route($routePrefix . '.dashboard') }}" class="nav-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['home'] }}"/></svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route($routePrefix . '.inventory.index') }}" class="nav-item active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['box'] }}"/></svg>
                <span>Inventory</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <a href="{{ route('home') }}" class="nav-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['shop'] }}"/></svg>
                <span>Back to Store</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['logout'] }}"/></svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <h1>Manage sizes</h1>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="error-box">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="error-box">{{ $errors->first() }}</div>
            @endif

            <section class="card" style="max-width: 640px;">
                <h2 class="page-title">{{ $product->name }}</h2>
                <p style="color: var(--muted); margin-top: 0;">
                    Enter the stock for each size. The product total is the sum of all sizes.
                </p>

                <form method="POST" action="{{ route($routePrefix . '.inventory.sizes.update', $product->id) }}">
                    @csrf
                    @method('PUT')

                    <div id="size-rows">
                        @foreach ($rows as $i => $row)
                            <div class="size-row">
                                <input type="text" name="sizes[{{ $i }}][size]" value="{{ $row['size'] }}" maxlength="20" placeholder="Size" style="width:110px;" required>
                                <input type="number" name="sizes[{{ $i }}][stock_quantity]" value="{{ $row['stock_quantity'] }}" min="0" style="width:110px;" required>
                                <button type="button" class="ghost-button" onclick="this.parentElement.remove()">Remove</button>
                            </div>
                        @endforeach
                    </div>

                    <div style="display:flex; gap:10px; margin-top:16px;">
                        <button type="button" class="ghost-button" id="add-size">+ Add size</button>
                        <button type="submit" class="button">Save sizes</button>
                        <a href="{{ route($routePrefix . '.inventory.index') }}" class="ghost-button" style="display:inline-block;">Back</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
</div>

<script>
    let nextIndex = {{ count($rows) + 10 }};

    document.getElementById('add-size').addEventListener('click', function () {
        const div = document.createElement('div');
        div.className = 'size-row';
        div.innerHTML =
            '<input type="text" name="sizes[' + nextIndex + '][size]" maxlength="20" placeholder="Size" style="width:110px;" required>' +
            '<input type="number" name="sizes[' + nextIndex + '][stock_quantity]" value="0" min="0" style="width:110px;" required>' +
            '<button type="button" class="ghost-button" onclick="this.parentElement.remove()">Remove</button>';
        document.getElementById('size-rows').appendChild(div);
        nextIndex++;
    });
</script>
</body>
</html>