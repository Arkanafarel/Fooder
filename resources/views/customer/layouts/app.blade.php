<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Fooder')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/customer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/customer-marketplace.css') }}">
    <link rel="stylesheet" href="{{ asset('css/customer-receipt.css') }}">
    @stack('styles')
</head>
<body class="cust-page marketplace-page">
@php
    $cartCount = collect(session('customer_cart.items', []))->sum();
@endphp
<div class="cust-shell">
    <header class="market-header">
        <div class="market-header-inner">
            <a class="market-brand" href="{{ route('customer.home') }}" aria-label="Fooder, beranda">
                <span class="market-brand-icon"><i class="fa-solid fa-utensils"></i></span>
                <span>Fooder</span>
            </a>

            <form class="market-search" action="{{ route('customer.menu.index') }}" method="GET" role="search">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari menu atau toko..." aria-label="Cari menu atau toko">
                <button type="submit">Cari</button>
            </form>

            <div class="market-header-actions">
                @if (auth()->guest() || auth()->user()->role === 'customer')
                    <a class="market-cart-link" href="{{ route('customer.pesanan.checkout') }}" aria-label="Keranjang, {{ $cartCount }} item">
                        <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                        <span>Keranjang</span>
                        @if ($cartCount > 0)
                            <b>{{ $cartCount }}</b>
                        @endif
                    </a>
                @endif
                @auth
                    <span class="market-account">
                        <span class="market-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                        <span class="market-account-name">{{ auth()->user()->name }}</span>
                    </span>
                @else
                    <a class="market-login" href="{{ route('login') }}">Masuk</a>
                @endauth
            </div>
        </div>

        <nav class="market-nav" aria-label="Navigasi utama">
            <div class="market-nav-inner">
                <a class="{{ request()->routeIs('customer.home') ? 'active' : '' }}" href="{{ route('customer.home') }}">Beranda</a>
                <a href="{{ route('customer.home') }}#toko">Toko &amp; Kantin</a>
                <a class="{{ request()->routeIs('customer.menu.*') ? 'active' : '' }}" href="{{ route('customer.menu.index') }}">Menu Pilihan</a>
                @auth
                    @if (auth()->user()->role === 'customer')
                        <a class="{{ request()->routeIs('customer.pesanan.index') ? 'active' : '' }}" href="{{ route('customer.pesanan.index') }}">Pesanan Saya</a>
                    @endif
                    <form class="market-logout" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Keluar</button>
                    </form>
                @endauth
            </div>
        </nav>
    </header>

    <main class="cust-main market-main">
        <div class="cust-content market-content">
            @if (session('success'))
                <div class="cust-flash market-flash" role="status">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="market-error" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <footer class="market-footer">
        <div class="market-footer-inner">
            <div>
                <a class="market-brand" href="{{ route('customer.home') }}">
                    <span class="market-brand-icon"><i class="fa-solid fa-utensils"></i></span>
                    <span>Fooder</span>
                </a>
                <p>Temukan menu dan toko favoritmu dengan mudah.</p>
            </div>
            <div>
                <strong>Jelajahi</strong>
                <a href="{{ route('customer.home') }}#toko">Toko &amp; Kantin</a>
                <a href="{{ route('customer.menu.index') }}">Menu Pilihan</a>
            </div>
            <div>
                <strong>Akun</strong>
                @if (auth()->check() && auth()->user()->role === 'customer')
                    <a href="{{ route('customer.pesanan.index') }}">Pesanan Saya</a>
                    <a href="{{ route('customer.feedback.create') }}">Feedback</a>
                @elseif (auth()->guest())
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}">Daftar</a>
                @endif
            </div>
        </div>
        <div class="market-footer-bottom">© {{ date('Y') }} Fooder. Pilihan kuliner untuk setiap hari.</div>
    </footer>
</div>
</body>
</html>
