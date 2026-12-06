@php
    $inStock = (int) ($item->stock_quantity ?? 0) > 0;
@endphp

<article class="card">
    <a href="{{ route('product.show', $item->id) }}" aria-label="View {{ $item->name }}">
        <div class="image">
            @if (is_file(public_path($item->main_image_path)))
                <img
                    src="{{ asset($item->main_image_path) }}"
                    alt="{{ $item->name }}"
                    loading="lazy"
                >
            @else
                <div class="placeholder">
                    Add photo:<br>{{ $item->main_image_path }}
                </div>
            @endif
        </div>
    </a>

    <div class="card-body">
        <span class="badge">{{ $item->condition }}</span>
        <h3>{{ $item->name }}</h3>

        <p class="price">
            ${{ number_format($item->price, 2) }}
        </p>

        <div class="card-actions">
            @if ($inStock)
                <span class="card-stock in">In Stock</span>

                <a
                    href="{{ route('product.show', $item->id) }}#order"
                    class="card-cart-btn"
                    aria-label="Order {{ $item->name }}"
                >
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="20" r="1.5"></circle>
                        <circle cx="18" cy="20" r="1.5"></circle>
                        <path d="M2 3h3l2.7 11.5a1 1 0 0 0 1 .8h8.9a1 1 0 0 0 1-.8L20 7H6"></path>
                    </svg>
                </a>
            @else
                <span class="card-stock out">Out of Stock</span>
            @endif
        </div>
    </div>
</article>