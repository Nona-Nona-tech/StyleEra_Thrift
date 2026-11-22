<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Products | StyleEra Thrift</title>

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
        max-width: 1150px;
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

    /* Navigation */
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
        border: 1px solid var(--line);
        border-radius: 9px;
        background: var(--white);
        color: var(--blue-dark);
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    .navigation a:hover {
        background: var(--blue-soft);
        border-color: #9bb8cf;
    }

 
    .heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-top: 24px;
        padding-bottom: 14px;
        border-bottom: 3px solid var(--blue);
    }

    .heading h1 {
        margin: 0;
        color: var(--blue-dark);
        font-size: clamp(26px, 4vw, 32px);
        line-height: 1.3;
    }

    .heading p {
        margin: 0;
        padding: 6px 12px;
        border: 1px solid #c8d9e7;
        border-radius: 999px;
        background: var(--blue-soft);
        color: var(--blue-dark);
        font-size: 13px;
        font-weight: 600;
    }

    .page-description {
        margin: 18px 0;
        color: var(--muted);
        font-size: 14px;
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
        white-space: nowrap;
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

   
    .table-wrapper {
        overflow-x: auto;
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 14px;
        box-shadow: 0 5px 18px rgba(54, 95, 125, 0.06);
    }

    table {
        width: 100%;
        min-width: 800px;
        border-collapse: collapse;
    }

    caption {
        padding: 14px 16px;
        background: var(--white);
        color: var(--blue-dark);
        text-align: left;
        font-size: 14px;
        font-weight: 600;
    }

    th,
    td {
        padding: 16px 14px;
        text-align: left;
        vertical-align: middle;
        border-bottom: 1px solid var(--line);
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

    /* Product name */
    tbody td:nth-child(3) {
        color: var(--blue-dark);
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    /* Price */
    tbody td:nth-child(5) {
        color: var(--blue-dark);
        font-weight: 700;
        white-space: nowrap;
    }

    td[colspan] {
        padding: 32px 16px;
        color: var(--muted);
        text-align: center;
    }

    .product-photo {
        display: block;
        width: 65px;
        height: 80px;
        object-fit: cover;
        border: 1px solid var(--line);
        border-radius: 8px;
    }

    .no-photo {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 65px;
        height: 80px;
        padding: 6px;
        border: 1px dashed #b8c8d5;
        border-radius: 8px;
        background: #f2f6fa;
        color: var(--muted);
        font-size: 12px;
        text-align: center;
    }

    .badge {
        display: inline-block;
        padding: 3px 10px;
        border: 1px solid #c8d9e7;
        border-radius: 20px;
        background: var(--blue-soft);
        color: var(--blue-dark);
        font-size: 12px;
        white-space: nowrap;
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
    .pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-top: 20px;
        padding: 14px 16px;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: var(--white);
        color: var(--muted);
        font-size: 14px;
    }

    .pagination-links {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }

    .pagination-links a {
        display: inline-block;
        padding: 6px 12px;
        border: 1px solid #c8d9e7;
        border-radius: 8px;
        background: var(--blue-soft);
        color: var(--blue-dark);
        font-weight: 600;
        text-decoration: none;
    }

    .pagination-links a:hover {
        background: var(--blue-dark);
        border-color: var(--blue-dark);
        color: var(--white);
    }

    .disabled {
        padding: 6px 12px;
        color: #657484;
    }
    @media (max-width: 700px) {
        body {
            padding: 18px 12px;
        }

        .container {
            margin: 10px auto;
        }

        .heading {
            gap: 12px;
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

        .pagination {
            align-items: flex-start;
        }
    }
</style>
        
</head>

<body>
    <main class="container">
        <nav class="navigation" aria-label="Admin navigation">
            <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
            <a href="{{ route('home') }}">View Store</a>
        </nav>

        <div class="heading">
            <h1>Manage Products</h1>
            <p>Total products: {{ $products->total() }}</p>
        </div>

        <p>
           <a href="{{ route('admin.products.create') }}" class="button">Add Product</a>
        </p>

        @if(session('success'))
        <p class="success" role="status">
            {{ session('success') }}
        </p>
        @endif
        <p class="page-description">
            View, add, edit, and remove your shop's products below.
        </p>

        <div class="table-wrapper">
            <table>
                <caption style="padding: 12px; text-align: left;">
                    Shop product catalogue
                </caption>

                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Photo</th>
                        <th scope="col">Product name</th>
                        <th scope="col">Category</th>
                        <th scope="col">Price</th>
                        <th scope="col">Condition</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>

                            <td>
                                @if (
                                    $product->main_image_path &&
                                    is_file(public_path($product->main_image_path))
                                )
                                    <img
                                        class="product-photo"
                                        src="{{ asset($product->main_image_path) }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                    >
                                @else
                                    <span class="no-photo">No photo</span>
                                @endif
                            </td>

                            <td>{{ $product->name }}</td>

                            <td>{{ $product->category_name }}</td>

                            <td>
                                ${{ number_format($product->price, 2) }}
                            </td>

                            <td>
                                <span class="badge">
                                    {{ $product->condition }}
                                </span>
                            </td>

                            <td>
                                <div class="actions">

                                    <a href="{{ route('product.show', ['id' => $product->id]) }}"
                                       class="act act-view" aria-label="View details of {{ $product->name }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        <span>View Details</span>
                                    </a>

                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                       class="act act-edit" aria-label="Edit {{ $product->name }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 20h9"/>
                                            <path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5z"/>
                                        </svg>
                                        <span>Edit</span>
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $product->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="act act-delete" aria-label="Delete {{ $product->name }}">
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
                            <td colspan="7">
                                No products have been added yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->total() > 0)
            <nav class="pagination" aria-label="Product list pages">
                <span>
                    Showing {{ $products->firstItem() }}
                    to {{ $products->lastItem() }}
                    of {{ $products->total() }} products
                </span>

                <div class="pagination-links">
                    @if ($products->onFirstPage())
                        <span class="disabled">Previous</span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}" rel="prev">
                            Previous
                        </a>
                    @endif

                    <span>
                        Page {{ $products->currentPage() }}
                        of {{ $products->lastPage() }}
                    </span>

                    @if ($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}" rel="next">
                            Next
                        </a>
                    @else
                        <span class="disabled">Next</span>
                    @endif
                </div>
            </nav>
        @endif
    </main>
</body>
</html>