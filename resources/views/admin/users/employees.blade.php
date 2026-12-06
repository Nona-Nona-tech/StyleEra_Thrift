<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees | StyleEra Thrift</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 24px;
            font-family: Arial, sans-serif;
            background: #f6f7f3;
            color: #24352b;
            line-height: 1.6;
        }

        .container { max-width: 1000px; margin: 20px auto; }

        .navigation {
            display: flex;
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
            font-size: 14px;
            text-decoration: none;
        }

        .button:hover { background: #294b65; }

        h1 { margin: 0 0 16px; color: #365f7d; }

        .success {
            margin-bottom: 20px;
            padding: 12px 16px;
            border-radius: 10px;
            background: #dcfce7;
            color: #166534;
            font-weight: 700;
        }

        .table-wrapper { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; background: white; }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #dce4eb;
            text-align: left;
        }

        th { background: #e8f0f7; color: #365f7d; }

        .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .page-link {
            padding: 8px 14px;
            border: 1px solid #cbd6c6;
            border-radius: 6px;
            background: white;
            color: #365f7d;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <main class="container">
        <nav class="navigation">
            <a href="{{ route('admin.dashboard') }}" class="button">Back to Dashboard</a>
            <a href="{{ route('admin.users.create') }}" class="button">Create Employee</a>
            <a href="{{ route('admin.employees.index') }}" class="button">View Employees</a>
        </nav>

        <h1>Employees</h1>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Created on</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td>{{ $employee->id }}</td>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->email }}</td>
                            <td>{{ $employee->created_at ?? 'Not recorded' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">No employee accounts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($employees->hasPages())
            <nav class="pagination" aria-label="Employee list pages">
                <div>
                    @if (! $employees->onFirstPage())
                        <a class="page-link" href="{{ $employees->previousPageUrl() }}">Previous</a>
                    @endif
                </div>

                <span>Page {{ $employees->currentPage() }} of {{ $employees->lastPage() }}</span>

                <div>
                    @if ($employees->hasMorePages())
                        <a class="page-link" href="{{ $employees->nextPageUrl() }}">Next</a>
                    @endif
                </div>
            </nav>
        @endif
    </main>
</body>
</html>