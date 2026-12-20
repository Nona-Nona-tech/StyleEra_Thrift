<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ isset($product) && $product ? $product->name . ' | StyleEra Thrift' : 'StyleEra Thrift' }}</title>

    <style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f6f7f3;
        color: #24352b;
        line-height: 1.6;
    }

    a {
        color: inherit;
        text-decoration: none;
    }

    a:focus-visible {
        outline: 3px solid #bb792b;
        outline-offset: 4px;
    }

    .container {
        width: min(1100px, 92%);
        margin: auto;
    }

    header {
        background: white;
        border-bottom: 1px solid #dce3da;
    }

    .logo {
        font-size: 24px;
        font-weight: 700;
        color: #285943;
        white-space: nowrap;
    }

    /* Homepage banner */

    .banner {
        margin-top: 30px;
        padding: 60px 40px;
        border-radius: 18px;
        overflow: hidden;
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: stretch;
        background: linear-gradient(135deg, #e4edde, #f3ead7);
    }

    .banner.no-image {
        grid-template-columns: 1fr;
    }

    .banner-text {
        padding: 60px 40px;
        align-self: center;
    }

    .banner-image img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
    }

    .banner h1 {
        margin: 0 0 14px;
        font-family: Georgia, serif;
        font-size: clamp(32px, 6vw, 56px);
        line-height: 1.1;
        font-weight: 400;
    }

    .banner h1 strong {
        display: block;
    }

    .banner p {
        max-width: 420px;
        margin: 0 0 24px;
        color: #40552d;
    }

    .banner-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    /* Store features */

    .features {
        position: relative;
        margin: -24px 24px 0;
        background: white;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        text-align: center;
    }

    .features div {
        padding: 16px 10px;
        border-right: 1px solid #eef1ea;
    }

    .features div:last-child {
        border-right: 0;
    }

    .features strong {
        display: block;
        font-size: 14px;
    }

    .features span {
        font-size: 12px;
        color: #596653;
    }
    .section {
        margin-top: 40px;
    }

    .section-head {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
    }

    .section-head h2 {
        margin: 0;
        font-size: 15px;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .section-head a {
        font-size: 13px;
        color: #596653;
        text-decoration: underline;
    }

    .circles {
        display: flex;
        gap: 22px;
        overflow-x: auto;
        padding: 16px 0 6px;
    }

    .circle-item {
        flex: none;
        width: 96px;
        text-align: center;
        font-size: 13px;
    }

    .circle {
        width: 80px;
        height: 80px;
        margin: 0 auto 8px;
        border-radius: 50%;
        background: #e7ebe2;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        font-family: Georgia, serif;
        font-size: 26px;
        color: #596653;
    }

    .circle img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .circle-item span.name {
        display: block;
    }

    .row-scroll {
        display: flex;
        gap: 16px;
        overflow-x: auto;
        padding: 16px 0 8px;
    }

    .row-item {
        flex: none;
        width: 210px;
    }

    /* Promotions */

    .promos {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-top: 40px;
    }

    .promo {
        padding: 26px;
        border-radius: 14px;
        background: #e4edde;
    }

    .promo.dark {
        background: #285943;
        color: white;
    }

    .promo.warm {
        background: #f3ead7;
    }

    .promo small {
        display: block;
        opacity: 0.8;
    }

    .promo h3 {
        margin: 6px 0 16px;
        font-family: Georgia, serif;
        font-size: 24px;
        font-weight: 400;
    }

    .promo .button {
        padding: 8px 16px;
    }

    .promo.dark .button {
        background: white;
        color: #285943;
    }

    .promo .soon {
        display: inline-block;
        border: 1px solid #9aa793;
        border-radius: 7px;
        padding: 8px 16px;
        color: #596653;
    }
    .categories {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin: 30px 0 28px;
    }

    .category {
        padding: 8px 17px;
        background: white;
        border: 1px solid #cbd6c6;
        border-radius: 24px;
    }

    .category:hover,
    .category.active {
        background: #285943;
        border-color: #285943;
        color: white;
    }
    .heading {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 15px;
        margin-top: 40px;
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }

    .card {
        background: white;
        border: 1px solid #dfe5da;
        border-radius: 12px;
        overflow: hidden;
    }

    .image {
        aspect-ratio: 4 / 5;
        background: #e7ebe2;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .placeholder {
        padding: 20px;
        text-align: center;
        color: #596653;
    }

    .card-body {
        padding: 16px;
    }

    .card h3 {
        margin: 10px 0;
        font-size: 17px;
    }

    .badge {
        display: inline-block;
        background: #edf2e6;
        color: #40552d;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 12px;
    }

    .price {
        color: #285943;
        font-size: 22px;
        font-weight: 700;
    }

    .button {
        display: inline-block;
        background: #285943;
        color: white;
        padding: 10px 16px;
        border-radius: 7px;
        text-align: center;
    }

    .button:hover {
        background: #193d2d;
    }

    .button.outline {
        background: transparent;
        color: #285943;
        border: 1px solid #285943;
    }

    .button.outline:hover {
        background: #285943;
        color: white;
    }

    .card .button {
        width: 100%;
    }

    /* Product details */

    .breadcrumb {
        margin: 25px 0;
    }

    .breadcrumb a {
        text-decoration: underline;
    }

    .detail {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
    }

    .detail .image {
        border-radius: 14px;
    }

    .detail h1 {
        line-height: 1.25;
    }

    .detail .price {
        font-size: 30px;
    }

    .specs div {
        display: grid;
        grid-template-columns: 110px 1fr;
        padding: 10px 0;
        border-bottom: 1px solid #dce3d5;
    }

    .specs dt {
        font-weight: 700;
    }

    .specs dd {
        margin: 0;
    }

    /* Values and footer */

    .values {
        background: #eef1ea;
        margin-top: 50px;
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        padding: 24px 0;
        text-align: center;
    }

    .values strong {
        display: block;
    }

    .values span {
        font-size: 13px;
        color: #596653;
    }

    footer {
        padding: 20px;
        text-align: center;
        border-top: 1px solid #dce3da;
        color: #596653;
    }
    .product-questions {
        margin-top: 32px;
        padding: 24px;
        background: white;
        border: 1px solid #dce3da;
        border-radius: 12px;
    }

    .question-form {
        margin-bottom: 28px;
    }

    .question-form label {
        display: block;
        font-weight: 700;
    }

    .question-form textarea {
        display: block;
        width: 100%;
        margin: 12px 0;
        padding: 12px;
        border: 1px solid #9aa793;
        border-radius: 7px;
        font: inherit;
        resize: vertical;
    }

    .question-form input,
    .question-form selectt{
        display: block;
        width: 100%;
        margin: 12px 0;
        border: 1px solid #9aa793;
        border-radius: 10px ;
        font: inherit;
    }

    .question-form button {
        border: 0;
        font: inherit;
        cursor: pointer;
    }

    .question-help,
    .question-meta {
        color: #596653;
        font-size: 14px;
    }

    .question-success {
        padding: 12px;
        background: #e4edde;
        color: #285943;
        border-radius: 7px;
    }

    .question-error {
        color: #b91c1c;
    }

    .question-item {
        padding: 20px 0;
        border-top: 1px solid #dce3da;
    }

    .question-text {
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .shop-answer {
        margin-top: 12px;
        padding: 14px;
        background: #f6f7f3;
        border-left: 3px solid #285943;
    }

    .answer-label {
        margin-top: 0;
        font-weight: 700;
    }

    .question-pagination {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 16px;
        margin-top: 20px;
    }

    .question-pagination a,
    .product-questions > p a {
        text-decoration: underline;
    }
    .site-header {
        background: #fff;
        border-bottom: 1px solid #dce3da;
    }

    .shop-header-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        min-height: 88px;
        padding: 16px 0;
    }

    .shop-header-top .logo {
        flex-shrink: 0;
        font-size: 25px;
        letter-spacing: -0.5px;
    }

  

    .shop-search {
        display: flex;
        align-items: center;
        flex: 1;
        gap: 4px;
        min-width: 0;
        max-width: 420px;
        min-height: 50px;
        margin: 0;
        padding: 4px 7px 4px 20px;
        border: 1px solid #e5e9ef;
        border-radius: 999px;
        background: #fff;
        box-shadow:
            0 5px 12px rgba(49, 65, 89, 0.12),
            0 1px 3px rgba(49, 65, 89, 0.05);
        transition:
            border-color 0.15s ease,
            box-shadow 0.15s ease;
    }

    .shop-search:hover {
        border-color: #cbd8e5;
        box-shadow: 0 6px 16px rgba(49, 65, 89, 0.15);
    }

    .shop-search:focus-within {
        border-color: #4a7fa7;
        box-shadow:
            0 0 0 3px rgba(74, 127, 167, 0.18),
            0 5px 12px rgba(49, 65, 89, 0.1);
    }

    .shop-search input {
        flex: 1;
        width: 100%;
        min-width: 0;
        padding: 8px 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        color: #24352b;
        font: inherit;
        font-size: 14px;
    }

    .shop-search input::placeholder {
        color: #677789;
        opacity: 1;
    }

    .shop-search input:focus-visible {
        outline: none;
    }

    .shop-search button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 42px;
        width: 42px;
        height: 42px;
        padding: 10px;
        border: 0;
        border-radius: 50%;
        background: transparent;
        color: #8583b0;
        cursor: pointer;
        transition:
            background 0.15s ease,
            color 0.15s ease;
    }

    .shop-search button svg {
        display: block;
        width: 25px;
        height: 25px;
    }

    .shop-search button:hover {
        background: #eef3f8;
        color: #365f7d;
    }

    .shop-search button:focus-visible {
        outline: 3px solid #365f7d;
        outline-offset: 2px;
    }

    .shop-account {
        flex-shrink: 0;
    }

    .account-dropdown {
        position: relative;
    }

    .account-trigger {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 10px 14px;
        border: 1px solid #dce3da;
        border-radius: 24px;
        background: #fff;
        color: #285943;
        font-size: 14px;
        font-weight: 600;
        list-style: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .account-trigger::-webkit-details-marker {
        display: none;
    }

    .account-trigger:hover,
    .account-dropdown[open] .account-trigger {
        background: #edf2e9;
        border-color: #9caf9b;
    }

    .account-trigger svg {
        flex-shrink: 0;
    }

    .account-avatar {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #285943;
        color: white;
        font-weight: 700;
    }

    .account-name {
        font-weight: 600;
    }

    .account-chevron {
        display: inline-block;
        flex-shrink: 0;
        width: 7px;
        height: 7px;
        margin-left: 4px;
        border-right: 2px solid currentColor;
        border-bottom: 2px solid currentColor;
        transform: translateY(-2px) rotate(45deg);
    }

    .account-dropdown[open] .account-chevron {
        transform: translateY(2px) rotate(225deg);
    }

    .account-panel,
    .account-pannel {
        position: absolute;
        top: calc(100% + 12px);
        right: 0;
        z-index: 100;
        width: 280px;
        max-width: calc(100vw - 32px);
        padding: 10px;
        border: 1px solid #dce3da;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 16px 40px rgba(36, 53, 43, 0.16);
        text-align: left;
    }

    .account-panel-heading,
    .account-pannel-heading {
        display: flex;
        flex-direction: column;
        gap: 4px;
        padding: 12px 14px 16px;
        margin-bottom: 8px;
        border-bottom: 1px solid #e7ece4;
    }

    .account-panel-heading span,
    .account-pannel-heading span {
        color: #687565;
        font-size: 12px;
    }

    .account-panel-heading strong,
    .account-pannel-heading strong {
        color: #24352b;
        font-size: 16px;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .account-panel-heading small,
    .account-pannel-heading small {
        color: #687565;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .account-panel-links {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .account-panel a,
    .account-pannel a {
        display: block;
        width: 100%;
        margin: 0;
        padding: 12px 14px;
        border-radius: 9px;
        color: #285943;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.4;
        text-align: left;
        text-decoration: none;
        white-space: normal;
    }

    .account-panel a:hover,
    .account-pannel a:hover {
        background: #eef4ea;
    }

    .account-logout {
        margin: 8px 0 0;
        padding-top: 10px;
        border-top: 1px solid #e7ece4;
    }

    .account-logout button {
        display: block;
        width: 100%;
        padding: 11px 14px;
        border: 0;
        border-radius: 9px;
        background: #fff3f1;
        color: #b42318;
        font: inherit;
        font-size: 14px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
    }

    .account-logout button:hover {
        background: #fee4df;
    }

    .account-trigger:focus-visible,
    .account-panel a:focus-visible,
    .account-pannel a:focus-visible,
    .account-logout button:focus-visible {
        outline: 3px solid #bb792b;
        outline-offset: 2px;
    }
    .guest-account-links {
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 14px;
        white-space: nowrap;
    }

    .signin-link {
        color: #285943;
    }

    .signin-link:hover {
        text-decoration: underline;
        text-underline-offset: 4px;
    }

    .register-link {
        padding: 9px 16px;
        border: 1px solid #285943;
        border-radius: 24px;
        background: #285943;
        color: #fff;
    }

    .register-link:hover {
        background: #193d2d;
    }
    .shop-category-nav {
        display: flex;
        align-items: center;
        gap: 28px;
        padding: 0 0 12px;
        overflow-x: auto;
    }

    .shop-category-nav a {
        flex-shrink: 0;
        padding: 7px 0;
        border-bottom: 2px solid transparent;
        color: #52614e;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        white-space: nowrap;
    }

    .shop-category-nav a:hover,
    .shop-category-nav a.active {
        border-bottom-color: #285943;
        color: #285943;
    }
    @media (max-width: 900px) {
        .grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .features {
            grid-template-columns: repeat(2, 1fr);
        }

        .promos {
            grid-template-columns: 1fr;
        }

        .shop-header-top {
            flex-wrap: wrap;
            gap: 14px;
        }

        .shop-account {
            margin-left: auto;
        }

        .shop-search {
            order: 3;
            flex: 0 0 100%;
            max-width: none;
        }

        .shop-category-nav {
            gap: 24px;
        }
    }

    @media (max-width: 700px) {
        .banner {
            grid-template-columns: 1fr;
        }

        .banner-image {
            order: -1;
            min-height: 220px;
        }

        .banner-text {
            padding: 28px 22px;
        }
    }
    @media (max-width: 600px) {
        .detail {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .grid {
            gap: 12px;
        }

        .card-body {
            padding: 12px;
        }

        .heading {
            display: block;
        }

        .features {
            margin: -24px 10px 0;
        }

        .values-grid {
            grid-template-columns: 1fr;
        }

        .shop-header-top {
            padding: 14px 0;
        }

        .shop-header-top .logo {
            font-size: 21px;
        }

        .account-trigger {
            gap: 6px;
            padding: 9px 11px;
            font-size: 12px;
        }

        .guest-account-links {
            gap: 10px;
            font-size: 12px;
        }

        .register-link {
            padding: 8px 12px;
        }

        .shop-search {
            min-height: 48px;
            padding-left: 16px;
        }

        .shop-search button {
            flex-basis: 40px;
            width: 40px;
            height: 40px;
        }
    }

    @media (max-width: 360px) {
        .grid {
            grid-template-columns: 1fr;
        }

        .shop-header-top .logo {
            font-size: 18px;
        }

        .account-trigger svg {
            display: none;
        }
    }
    .card-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-top: 10px;
}
.card-stock {
    font-size: 12px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
}
.card-stock.in { background: #dcfce7; color: #166534; }
.card-stock.out { background: #fee2e2; color: #991b1b; }
.card-cart-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: #d4a017;
    color: #fff;
    text-decoration: none;
}
.card-cart-btn:hover { background: #b8860b; }
</style>
</head>
    <body>
    @php
    $isHome = !isset($product) && !isset($selectedCategory) && empty($search ?? '');
    @endphp

    <header class="site-header">
        <div class="container">
            <div class="shop-header-top">
                <a href="{{ route('home') }}" class="logo">StyleEra Thrift</a>

                <form action="{{ route('home') }}" method="GET" class="shop-search" role="search">
                    <input
                        id="shop-search-input"
                        type="search"
                        name="q"
                        value="{{ $search ?? '' }}"
                        placeholder="Search clothing..."
                        aria-label="Search clothing"
                    >

                    <button type="submit" aria-label="Search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="10.5" cy="10.5" r="6.5"></circle>
                            <line x1="15.5" y1="15.5" x2="20" y2="20"></line>
                        </svg>
                    </button>
                </form>

                <div class="shop-account">
                    @auth
                        <details class="account-dropdown">
                            <summary class="account-trigger">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M4 21v-2a8 8 0 0 1 16 0v2"></path>
                                </svg>

                                <span>
                                    @can('access-admin')
                                        Admin Account
                                    @else
                                        My Account
                                    @endcan
                                </span>

                                <span class="account-chevron" aria-hidden="true"></span>
                            </summary>

                            <div class="account-pannel">
                                <div class="account-pannel-heading">
                                    <span>Signed in as</span>
                                    <strong>{{ auth()->user()->name }}</strong>
                                </div>

                                @can('access-staff')
                                    <a href="{{ route('staff.dashboard') }}">
                                        Staff Dashboard
                                    </a>
                                @endcan

                                @can('access-admin')
                                    <a href="{{ route('admin.dashboard') }}">
                                        Admin Dashboard
                                    </a>
                                @endcan

                                <a href="{{ route('profile.edit') }}">
                                    My Profile
                                </a>

                                @if(auth()->user()->role ==='customer')
                                    <a href="{{ route('cart.index') }}">My Cart</a>
                                    <a href="{{ route('customer.orders.index') }}">My Orders</a>
                                @endif

                                <form action="{{ route('logout') }}" method="POST" class="account-logout">
                                    @csrf

                                    <button type="submit">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </details>
                    @else
                        <div class="guest-account-links">
                            <a href="{{ route('login') }}" class="signin-link">
                                Sign in
                            </a>

                            <a href="{{ route('register') }}" class="register-link">
                                Register
                            </a>
                        </div>
                    @endauth
                </div>
            </div>

            <nav class="shop-category-nav" aria-label="main navigation">
                <a
                    href="{{ route('home') }}"
                    class="{{ $isHome ? 'active' : '' }}"
                    @if ($isHome) aria-current="page" @endif
                >
                    Home
                </a>

                @foreach (($categories ?? []) as $key => $label)
                    <a
                        href="{{ route('category', $key) }}"
                        class="{{ ($selectedCategory ?? null) === $key ? 'active' : '' }}"
                        @if (($selectedCategory ?? null) === $key) aria-current="page" @endif
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <p role="status" style="padding: 14px; background: #e4edde; border-radius: 7px;">
                {{ session('success') }}
            </p>
        @endif

        @if (isset($product) && $product)
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                /
                <a href="{{ route('category', $product->category) }}">
                    {{ $categories[$product->category] }}
                </a>
                / {{ $product->name }}
            </div>

            <section class="detail">
                <div class="image">
                    @if ($product->main_image_path && is_file(public_path($product->main_image_path)))
                        <img
                            src="{{ asset($product->main_image_path) }}"
                            alt="{{ $product->name }}"
                        >
                    @else
                        <div class="placeholder">
                            Add photo:<br>{{ $product->main_image_path }}
                        </div>
                    @endif
                </div>

                <div>
                    <span class="badge">{{ $product->condition }}</span>

                    <h1>{{ $product->name }}</h1>

                    <p class="price">
                        ${{ number_format($product->price, 2) }}
                    </p>

                    @php 
                    $stock=(int) ($product->stock_quantity ?? 0); 
                    @endphp

                    @if ($stock > 0)
                        <p style="display: inline-block; padding: 6px 14px; border-radius: 999px; background: #dcfce7; color: #166534; font-weight: 700;">In Stock</p>

                    @else
                        <p style="display: inline-block;padding: 6px 14px; border-radius: 999px; background: #fee2e2; color: #991b1b; font-weight: 700;">Out of stock</p>
                    @endif

                    <dl class="specs">
                        <div><dt>Category</dt><dd>{{ $categories[$product->category] }}</dd></div>
                        <div><dt>Size</dt><dd>{{ ($sizes ?? collect())->isNotEmpty() ? $sizes->pluck('size')->implode(', ') : $product->size }}</dd></div>
                        <div><dt>Color</dt><dd>{{ $product->color }}</dd></div>
                        <div><dt>Condition</dt><dd>{{ $product->condition }}</dd></div>

                    </dl>

                    <h2>Description</h2>
                    <p>{{ $product->description }}</p>
                
                <section class="product-questions" id="order">
                    <h2>Place an Order</h2>

                    @if (session('error'))
                        <p role="alert" style="padding: 14px; background: #fee2e2; border-radius: 7px; color: #991b1b; font-weight: 700;">
                            {{ session('error') }}
                        </p>
                    @endif

                    @if ($errors->any())
                        <p role="alert" style="padding: 14px; background: #fee2e2; border-radius: 7px; color: #991b1b; font-weight: 700;">
                            {{ $errors->first() }}
                        </p>
                    @endif

                    @auth
                        @if (auth()->user()->role === 'customer')

                            @if($stock < 1)
                                <p class="question-help">This products is out of stock.</p>
                                @else
                            <form
                                action="{{ route('products.orders.store',['productId' =>$product->id]) }}"
                                method="POST"
                                class="question-form"
                        >
                            @csrf
                            @php
                            $productSizes=$sizes ?? collect();
                            @endphp

                            @if ($productSizes->isNotEmpty())
                                <label for="size">Sizes</label>
                                <select id="size" name="size" required>
                                    <option value="">Choose a size</option>
                                    @foreach ($productSizes as $s)
                                        <option value="{{ $s->size }}" @disabled($s->stock_quantity<1) @selected(old('size')=== $s->size)>
                                            {{ $s->size }} {{ $s->stock_quantity<1 ? '(Out of Stock)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @endif
                            <label for="quantity">Quantity(max{{min($stock,10)  }})</label>
                            <input id="quantity" name="quantity" type="number" min="1" max="{{ min($stock, 10) }}" value="{{ old('quantity', 1) }}" required>

                            <label for="customer_name">Your name</label>
                            <input id="customer_name" name="customer_name" type="text" maxlength="100" value="{{ old('customer_name', auth()->user()->name) }}" required>

                            <label for="customer_phone">Phone number</label>
                            <input id="customer_phone" name="customer_phone" type="tel" maxlength="30" value="{{ old('customer_phone') }}" required>
                            
                            <label for="delivery_address">Delivery address</label>
                            <textarea id="delivery_address" name="delivery_address" rows="3" maxlength="500" required>{{ old('delivery_address') }}</textarea>

                            <label for="notes">Notes (optional)</label>
                            <textarea id="notes" name="notes" rows="3" maxlength="1000">{{ old('notes') }}</textarea>
                                  

                            <button type="submit" class="button">
                                Place Order
                        </button>

                        <button type="submit"
                                class="button outline" formaction="{{ route('cart.store', ['productId' => $product->id]) }}"
                                formnovalidate> Add to Cart</button>
                    </form>
                    @endif
                @else
                 
                    <p class="question-help">
                        Only customer accounts can place orders.
                    </p>
                @endif
            @else
                    <p>
                        <a href="{{ route('login') }}">Log in</a>
                            to place an order.
                    </p>
                @endauth
                </section>
                </div>
            </section>

            <section class="product-questions" id="questions">
                <h2>Questions &amp; Answers</h2>

                @if (session('status') || session('success'))
                    <p class="question-success" role="status">
                        {{ session('status') ?? session('success') }}
                    </p>
                @endif

                @auth
                    @if (auth()->user()->role === 'customer')
                        <form
                            action="{{ route('products.questions.store', ['product' => $product->id]) }}"
                            method="POST"
                            class="question-form"
                        >
                            @csrf

                            <label for="question">
                                Ask about this product
                            </label>

                            <p class="question-help" id="question-help">
                                Your question will be public. Do not include your
                                email address, phone number, or delivery address.
                            </p>

                            <textarea
                                id="question"
                                name="question"
                                rows="4"
                                maxlength="1000"
                                aria-describedby="question-help"
                                required
                            >{{ old('question') }}</textarea>

                            @error('question')
                                <p class="question-error">{{ $message }}</p>
                            @enderror

                            <button type="submit" class="button">
                                Submit Question
                            </button>
                        </form>
                    @endif
                @else
                    <p>
                        <a href="{{ route('login') }}">Log in</a>
                        to ask a question about this product.
                    </p>
                @endauth

                <div class="question-list">
                    @forelse ($questions as $question)
                        <article class="question-item">
                            <p class="question-meta">
                                {{ $question->customer_name }}
                                ·
                                {{ \Illuminate\Support\Carbon::parse($question->created_at)->format('d M Y') }}
                            </p>

                            <p class="question-text">{{ $question->question }}</p>

                            @if ($question->answer !== null)
                                <div class="shop-answer">
                                    <p class="answer-label">
                                        Reply from StyleEra Thrift
                                    </p>

                                    <p class="question-text">{{ $question->answer }}</p>
                                </div>
                            @else
                                <p class="question-help">Waiting for a reply.</p>
                            @endif

                            @can('access-admin')
                                <form
                                    action="{{ route('admin.questions.update', ['id' => $question->id]) }}"
                                    method="POST"
                                    class="question-form admin-answer-form"
                                >
                                    @csrf
                                    @method('PUT')

                                    <label for="answer-{{ $question->id }}">
                                        {{ $question->answer === null ? 'Write a public shop reply' : 'Edit your public shop reply' }}
                                    </label>

                                    <textarea
                                        id="answer-{{ $question->id }}"
                                        name="answer"
                                        rows="4"
                                        maxlength="2000"
                                        required
                                    >{{ (string) old('question_id') === (string) $question->id ? old('answer', $question->answer) : $question->answer }}</textarea>

                                    <input
                                        type="hidden"
                                        name="question_id"
                                        value="{{ $question->id }}"
                                    >

                                    @if ((string) old('question_id') === (string) $question->id)
                                        @error('answer')
                                            <p class="question-error">{{ $message }}</p>
                                        @enderror
                                    @endif

                                    <button type="submit" class="button">
                                        {{ $question->answer === null ? 'Save Answer' : 'Update Answer' }}
                                    </button>
                                </form>
                            @endcan
                        </article>
                    @empty
                        <p>No questions yet.</p>
                    @endforelse
                </div>

                @if ($questions->hasPages())
                    <nav class="question-pagination" aria-label="Questions pagination">
                        @if ($questions->previousPageUrl())
                            <a href="{{ $questions->previousPageUrl() }}#questions">
                                Previous
                            </a>
                        @endif

                        <span>
                            Page {{ $questions->currentPage() }}
                            of {{ $questions->lastPage() }}
                        </span>

                        @if ($questions->nextPageUrl())
                            <a href="{{ $questions->nextPageUrl() }}#questions">
                                Next
                            </a>
                        @endif
                    </nav>
                @endif
            </section>
        @else
            @if ($isHome)
                <section class="banner {{ is_file(public_path('images/banner.jpg')) ? '' : 'no-image' }}">
                    <div class="banner-text">
                        <h1>Give clothes <strong>a second life</strong></h1>
                        <p>Pre-loved and new pieces from sellers in Cambodia. Trendy styles, friendly prices, good for the planet.</p>

                        <div class="banner-buttons">
                            <a href="#new" class="button">Shop new arrivals</a>
                            <a href="#all" class="button outline">Browse all clothing</a>
                        </div>
                    </div>

                    @if (is_file(public_path('images/banner.jpg')))
                        <div class="banner-image">
                            <img src="{{ asset('images/banner.jpg') }}" alt="Clothing from StyleEra Thrift">
                        </div>
                    @endif
                </section>

                <section class="features">
                    <div><strong>Secondhand &amp; new</strong><span>Affordable pieces for everyone</span></div>
                    <div><strong>Ask the seller</strong><span>Questions on every product</span></div>
                    <div><strong>Easy search</strong><span>Find items in seconds</span></div>
                    <div><strong>Sustainable</strong><span>Reuse clothes, reduce waste</span></div>
                </section>

                <section class="section">
                    <div class="section-head">
                        <h2>Shop by category</h2>
                        <a href="#all">View all</a>
                    </div>

                    <div class="circles">
                        @foreach (($categories ?? []) as $key => $label)

                            @php
                            $first = ($products ?? collect())->firstWhere('category', $key);
                            @endphp


                            <a href="{{ route('category', $key) }}" class="circle-item">
                                <span class="circle">
                                    @if ($first && $first->main_image_path && is_file(public_path($first->main_image_path)))
                                        <img src="{{ asset($first->main_image_path) }}" alt="">
                                    @else
                                        {{ mb_substr($label, 0, 1) }}
                                    @endif
                                </span>

                                <span class="name">{{ $label }}</span>
                            </a>
                        @endforeach
                    </div>
                </section>

                <section class="section" id="new">
                    <div class="section-head">
                        <div>
                            <h2>New arrivals</h2>
                            <small>Fresh styles. Just in.</small>
                        </div>

                        <a href="#all">View all</a>
                    </div>

                    <div class="row-scroll">
                        @foreach (($products ?? collect())->sortByDesc('id')->take(6) as $item)
                            <div class="row-item">
                                @include('partials.product_card', ['item' => $item])
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="promos">
                    <div class="promo dark">
                        <small>Student-friendly</small>
                        <h3>Affordable style</h3>
                        <a href="#all" class="button">Shop now</a>
                    </div>

                    <div class="promo warm">
                        <small>Just listed</small>
                        <h3>New arrivals</h3>
                        <a href="#new" class="button">Shop now</a>
                    </div>

                    <div class="promo">
                        <small>Got clothes you no longer wear?</small>
                        <h3>Sell them here</h3>
                        <span class="soon">Coming soon</span>
                    </div>
                </section>
            @else
                <nav class="categories" aria-label="Clothing categories">
                    <a
                        href="{{ route('home') }}"
                        class="category {{ ($selectedCategory ?? null) === null ? 'active' : '' }}"
                    >
                        All
                    </a>

                    @foreach (($categories ?? []) as $key => $label)
                        <a
                            href="{{ route('category', $key) }}"
                            class="category {{ ($selectedCategory ?? null) === $key ? 'active' : '' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>
            @endif

            <div class="heading" id="all">
                <h2>
                    @if (!empty($search))
                        Results for "{{ $search }}"
                    @else
                        {{ ($selectedCategory ?? null) ? ($categories ?? [])[$selectedCategory] : 'All Clothing' }}
                    @endif
                </h2>

                <p>{{ ($products ?? collect())->count() }} products</p>
            </div>

            <section class="grid" aria-label="Product listings">
                @forelse (($products ?? collect()) as $item)
                    @include('partials.product_card', ['item' => $item])
                @empty
                    <p>{{ !empty($search) ? 'No products match your search.' : 'No products in this category yet.' }}</p>
                @endforelse
            </section>
        @endif
    </main>

    <section class="values">
        <div class="container values-grid">
            <div><strong>Sustainable fashion</strong><span>Better for you, better for the planet.</span></div>
            <div><strong>Affordable prices</strong><span>Good style should not cost a lot.</span></div>
            <div><strong>Community focused</strong><span>Buyers and sellers, side by side.</span></div>
        </div>
    </section>

    <footer>
        StyleEra Thrift
    </footer>
</body>
</html>

</html>