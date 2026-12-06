<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registered Customers | StyleEra Thrift</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px;
            font-family: Arial, sans-serif;
            background: #f6f7f3;
            color: #24352b;
            line-height: 1.6;
        }

        .container {
            max-width: 1000px;
            margin: 20px auto;
        }

        a {
            color: #285943;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 18px;
            border: 1px solid #0096FF;
            border-radius: 40px;
            background: #0096FF;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s;
        }

        .button:hover {
            background: #0077cc;
        }

        .button.secondary {
            background: #ffffff;
            color: #0077cc;
        }

        .button.secondary:hover {
            background: #e8f0f7;
        }

        .button:focus-visible {
            outline: 3px solid #bb792b;
            outline-offset: 2px;
        }

        h1 {
            margin: 0 0 8px;
            color: #365f7d;
        }

        .success {
            margin-bottom: 20px;
            padding: 12px 16px;
            border-radius: 10px;
            background: #dcfce7;
            color: #166534;
            font-weight: 700;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #dfe5da;
            text-align: left;
        }

        th {
            background: #e4edde;
        }

        .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .page-link {
            display: inline-block;
            padding: 8px 14px;
            border: 1px solid #cbd6c6;
            border-radius: 6px;
            background: white;
            text-decoration: none;
        }
        .navigation {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }
        .button {
            display: inline-block;
            padding: 9px 16px;
            border: 1px solid #365f7d;
            border-radius: 9px;
            background: #365f7d;
            color: #ffffff;
            font: inherit;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }
        .button:hover {
            background: #294b65;
        }

        .button:focus-visible {
            outline: 3px solid #4a7fa7;
            outline-offset: 3px;
        }

    </style>
</head>

<body>
    <main class="container">
        <div class="actions">
            <a href="{{ route('admin.dashboard') }}" class="button">Back to Dashboard</a>
            <a href="{{ route('admin.users.index') }}" class="button">View Customers</a>
        </div>

        <h1>Registered Customers</h1>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <p>
            This page lists customer accounts only.
            Admin accounts are not shown.
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Registered on</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                {{ $user->created_at ?? 'Not recorded' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                No customer accounts found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <nav class="pagination" aria-label="Customer list pages">
                <div>
                    @if (! $users->onFirstPage())
                        <a class="page-link" href="{{ $users->previousPageUrl() }}">Previous</a>
                    @endif
                </div>

                <span>
                    Page {{ $users->currentPage() }}
                    of {{ $users->lastPage() }}
                </span>

                <div>
                    @if ($users->hasMorePages())
                        <a class="page-link" href="{{ $users->nextPageUrl() }}">Next</a>
                    @endif
                </div>
            </nav>
        @endif
    </main>
</body>
</html>