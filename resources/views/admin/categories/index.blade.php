<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Categories | StyleEra Thrift</title>

    <style>
    * {
        box-sizing: border-box;
    }

    :root {
        --page: #f6f7f3;
        --blue: #4A7FA7;
        --blue-soft: #e8f0f7;
        --blue-dark: #365f7d;
        --blue-hover: #294b65;
        --text: #24352b;
        --muted: #526577;
        --line: #dce4eb;
        --white: #ffffff;
        --danger: #b42318;
        --danger-soft: #fef3f2;
    }

    body {
        margin: 0;
        padding: 24px;
        font-family: Arial, sans-serif;
        background: var(--page);
        color: var(--text);
        line-height: 1.6;
    }

    .container {
        max-width: 1100px;
        margin: 20px auto;
    }

    a {
        color: var(--blue-dark);
        text-underline-offset: 4px;
    }

    a:hover {
        color: var(--blue-hover);
    }

    a:focus-visible,
    button:focus-visible {
        outline: 3px solid var(--blue-dark);
        outline-offset: 3px;
    }

    .container > a {
        display: inline-block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    .container > a::before {
        content: "\2190";
        margin-right: 8px;
    }

    .container > a:hover {
        text-decoration: underline;
    }

    h1 {
        margin: 12px 0 18px;
        padding-bottom: 14px;
        border-bottom: 3px solid var(--blue);
        color: var(--blue-dark);
        font-size: clamp(26px, 4vw, 32px);
        line-height: 1.3;
    }
    .button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 18px;
        border: 1px solid var(--blue-dark);
        border-radius: 10px;
        background: var(--blue-dark);
        color: var(--white);
        font: inherit;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(54, 95, 125, 0.12);
        transition:
            background 0.15s ease,
            border-color 0.15s ease;
    }

    .button:hover {
        background: var(--blue-hover);
        border-color: var(--blue-hover);
        color: var(--white);
    }
    .success {
        padding: 14px 16px;
        border: 1px solid #c8d9e7;
        border-left: 4px solid var(--blue);
        border-radius: 10px;
        background: var(--blue-soft);
        color: var(--blue-dark);
        overflow-wrap: anywhere;
    }
    .error {
        padding: 14px 16px;
        border: 1px solid #fecdca;
        border-left: 4px solid var(--danger);
        border-radius: 10px;
        background: var(--danger-soft);
        color: #8a261d;
        overflow-wrap: anywhere;
    }
    .table-wrapper {
        margin-top: 24px;
        overflow-x: auto;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: var(--white);
        box-shadow: 0 5px 18px rgba(54, 95, 125, 0.06);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: var(--white);
    }

    th,
    td {
        padding: 16px 14px;
        border-bottom: 1px solid var(--line);
        text-align: left;
        vertical-align: middle;
    }

    th {
        background: var(--blue);
        color: var(--white);
        font-size: 14px;
        font-weight: 700;
        white-space: nowrap;
    }

    td {
        font-size: 14px;
    }

    tbody tr:last-child td {
        border-bottom: 0;
    }

    tbody tr:hover {
        background: #f5f8fb;
    }
    tbody td:nth-child(2) {
        color: var(--blue-dark);
        font-weight: 600;
    }
    tbody td:nth-child(3) {
        color: var(--muted);
        overflow-wrap: anywhere;
    }
    td[colspan] {
        padding: 32px 16px;
        color: var(--muted);
        text-align: center;
    }
    .actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: nowrap;
    }

    .actions form {
        margin: 0;
    }

    .act {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 38px;
        padding: 8px 14px;
        border: 1px solid transparent;
        border-radius: 8px;
        font: inherit;
        font-size: 14px;
        line-height: 1.2;
        white-space: nowrap;
        text-decoration: none;
        cursor: pointer;
        transition:
            background 0.15s ease,
            color 0.15s ease,
            border-color 0.15s ease;
    }

    .act svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }
    .act-view {
        background: var(--blue-dark);
        color: var(--white);
        border-color: var(--blue-dark);
    }

    .act-view:hover {
        background: var(--blue-hover);
        color: var(--white);
        border-color: var(--blue-hover);
    }
    .act-edit {
        background: var(--white);
        color: var(--blue-dark);
        border-color: var(--blue-dark);
    }

    .act-edit:hover {
        background: var(--blue-soft);
        color: var(--blue-hover);
        border-color: var(--blue-hover);
    }
    .act-delete {
        background: var(--danger-soft);
        color: var(--danger);
        border-color: #fecdca;
    }
    .act-delete:hover {
        background: var(--danger);
        color: var(--white);
        border-color: var(--danger);
    }
    @media (max-width: 700px) {
        body {
            padding: 18px 12px;
        }

        .container {
            margin: 10px auto;
        }

        th,
        td {
            padding: 12px 10px;
        }

        .act span {
            display: none;
        }

        .act {
            min-width: 38px;
            padding: 9px 10px;
        }
    }
    .navigation {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

    .navigation a {
            display: inline-flex;
            align-items: center;
            padding: 8px 14px;
            border: 1px solid #dce4eb;
            border-radius: 9px;
            background: #ffffff;
            color: #365f7d;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

    .navigation a:hover {
            background: #e8f0f7;
            color: #294b65;
            border-color: #9bb8cf;
        }

    .navigation a:focus-visible {
            outline: 3px solid #365f7d;
            outline-offset: 3px;
        }
</style>
</head>

<body>
    <main class="container">
        <nav class="navigation" aria-label="Admin navigation">
            <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
            <a href="{{ route("home") }}">View Store</a>
        </nav>
        <h1>Manage Categories</h1>

        <p>
            <a
                href="{{ route('admin.categories.create') }}"
                class="button"
            >
                Add Category
            </a>
        </p>

        @if (session('success'))
            <p class="success" role="status">
                {{ session('success') }}
            </p>
        @endif

        @if (session('error'))
            <p class="error" role="alert">
                {{ session('error') }}
            </p>
        @endif

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Products</th>
                        <th>Customer page</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->slug }}</td>
                            <td>{{ $category->products_count }}</td>

                            <td>
                                <a href="{{ route('category', [
                                    'category' => $category->slug
                                ]) }}"
                                   class="act act-view" aria-label="View category {{ $category->name }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <span>View Category</span>
                                </a>
                            </td>

                            <td>
                                <div class="actions">

                                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                                       class="act act-edit" aria-label="Edit {{ $category->name }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 20h9"/>
                                            <path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5z"/>
                                        </svg>
                                        <span>Edit</span>
                                    </a>

                                    <form
                                        action="{{ route('admin.categories.destroy', [
                                            'id' => $category->id
                                        ]) }}"
                                        method="POST"
                                        onsubmit="return confirm('Delete this category? This action cannot be undone.');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="act act-delete" aria-label="Delete {{ $category->name }}">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M3 6h18"/>
                                                <path d="M8 6V4h8v2"/>
                                                <path d="M6 6l1 14h10l1-14"/>
                                            </svg>
                                            <span>Delete</span>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                No categories found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>