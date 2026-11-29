@extends('layouts.admin')

@section('content')
@php
    $cards = [
        ['title' => 'TOTAL PENGGUNA', 'value' => $users, 'sub' => 'Akun terdaftar di sistem', 'footer' => 'Kelola Pengguna', 'color' => '#3b82f6', 'iconClass' => 'kpi-icon-blue', 'route' => 'admin.users', 'icon' => 'fa-solid fa-users'],
        ['title' => 'TOKO AKTIF', 'value' => $stores, 'sub' => 'Mitra toko & kantin', 'footer' => 'Lihat Toko', 'color' => '#10b981', 'iconClass' => 'kpi-icon-green', 'route' => 'admin.stores', 'icon' => 'fa-solid fa-store'],
        ['title' => 'KATEGORI MENU', 'value' => $categories, 'sub' => 'Pengelompokan produk', 'footer' => 'Kelola Kategori', 'color' => '#f59e0b', 'iconClass' => 'kpi-icon-orange', 'route' => 'admin.categories', 'icon' => 'fa-solid fa-tags'],
        ['title' => 'TOTAL PRODUK', 'value' => $products, 'sub' => 'Menu tersedia di seluruh toko', 'footer' => 'Pantau Produk', 'color' => '#ff642f', 'iconClass' => 'kpi-icon-orange', 'route' => 'admin.products', 'icon' => 'fa-solid fa-bowl-food'],
        ['title' => 'PESANAN MASUK', 'value' => $orders, 'sub' => 'Total pesanan tercatat', 'footer' => 'Monitoring Pesanan', 'color' => '#3b82f6', 'iconClass' => 'kpi-icon-blue', 'route' => 'admin.orders', 'icon' => 'fa-solid fa-receipt'],
        ['title' => 'PEMBAYARAN LUNAS', 'value' => $paid, 'sub' => 'Transaksi berhasil dibayar', 'footer' => 'Pantau Pembayaran', 'color' => '#10b981', 'iconClass' => 'kpi-icon-green', 'route' => 'admin.payments', 'icon' => 'fa-solid fa-money-bill-wave'],
    ];
@endphp

<div class="dashboard-header-card" style="margin-bottom:0; display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
    <h1 class="dashboard-header-title">Ringkasan Operasional Sistem</h1>

    <form method="get" style="display:flex; gap:10px; align-items:end; flex-wrap:wrap; margin:0;">
        <label style="font-size:11.5px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">
            Dari
            <input class="input" type="date" name="from" value="{{ $from }}" style="display:block; margin:4px 0 0; padding:7px 11px;">
        </label>
        <label style="font-size:11.5px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">
            Sampai
            <input class="input" type="date" name="to" value="{{ $to }}" style="display:block; margin:4px 0 0; padding:7px 11px;">
        </label>
        <button class="btn" type="submit" style="padding:8px 15px;"><i class="fa-solid fa-filter"></i> Terapkan</button>
        @if($from || $to)
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary" style="padding:8px 14px;">Reset</a>
        @endif
    </form>
</div>

<div class="kpi-grid" style="margin-bottom:0;">
    @foreach($cards as $c)
        <div class="kpi-card" onclick="window.location.href='{{ route($c['route']) }}'" style="cursor:pointer;">
            <div>
                <div class="kpi-top">
                    <span class="kpi-label">{{ $c['title'] }}</span>
                    <span class="kpi-icon-circle {{ $c['iconClass'] }}">
                        <i class="{{ $c['icon'] }}"></i>
                    </span>
                </div>
                <div class="kpi-value-main">{{ number_format($c['value']) }}</div>
                <div class="kpi-subtext">{{ $c['sub'] }}</div>
            </div>
            <div class="kpi-footer-row">
                <span class="kpi-footer-left">{{ $c['footer'] }}</span>
                <span class="kpi-footer-right" style="color:var(--primary); font-weight:700;">Buka &rarr;</span>
            </div>
        </div>
    @endforeach
</div>

<div class="grid">
    <div class="card">
        <h3 style="margin:0 0 18px; font-size:16px; font-weight:800; color:var(--text-main);">Ringkasan Data</h3>
        @php $max = max(1, max(array_column($cards, 'value'))); @endphp
        @foreach($cards as $c)
            <div style="margin-bottom:14px;">
                <div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:5px;">
                    <span style="font-weight:600; color:var(--text-body); text-transform:capitalize;">{{ strtolower($c['title']) }}</span>
                    <strong>{{ number_format($c['value']) }}</strong>
                </div>
                <div style="height:9px; background:#eef2f7; border-radius:99px; overflow:hidden;">
                    <div style="height:100%; width:{{ ($c['value'] / $max) * 100 }}%; background:{{ $c['color'] }}; border-radius:99px;"></div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <h3 style="margin:0 0 18px; font-size:16px; font-weight:800; color:var(--text-main);">Status Pesanan</h3>
        @php $maxOrders = max(1, $orderStats->max() ?? 0); @endphp
        @forelse($orderStats as $status => $total)
            <div style="margin-bottom:13px;">
                <div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:5px;">
                    <span style="text-transform:capitalize; font-weight:600;">{{ $status }}</span>
                    <strong>{{ $total }}</strong>
                </div>
                <div style="height:9px; background:#eef2f7; border-radius:99px; overflow:hidden;">
                    <div style="height:100%; width:{{ ($total / $maxOrders) * 100 }}%; background:#ff642f; border-radius:99px;"></div>
                </div>
            </div>
        @empty
            <p style="color:var(--text-muted); font-size:13px;">Belum ada data pesanan.</p>
        @endforelse

        <h3 style="margin:22px 0 14px; font-size:16px; font-weight:800; color:var(--text-main);">Status Pembayaran</h3>
        @php $maxPayments = max(1, $paymentStats->max() ?? 0); @endphp
        @forelse($paymentStats as $status => $total)
            <div style="margin-bottom:10px;">
                <div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:5px;">
                    <span style="text-transform:capitalize; font-weight:600;">{{ $status }}</span>
                    <strong>{{ $total }}</strong>
                </div>
                <div style="height:8px; background:#eef2f7; border-radius:99px; overflow:hidden;">
                    <div style="height:100%; width:{{ ($total / $maxPayments) * 100 }}%; background:#06b6d4; border-radius:99px;"></div>
                </div>
            </div>
        @empty
            <p style="color:var(--text-muted); font-size:13px;">Belum ada data pembayaran.</p>
        @endforelse
    </div>
</div>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <div style="display:flex; align-items:center; gap:10px;">
            <span class="kpi-icon-circle kpi-icon-orange" style="width:34px; height:34px; font-size:14px;">
                <i class="fa-solid fa-utensils"></i>
            </span>
            <h3 style="margin:0; font-size:16px; font-weight:800; color:var(--text-main);">Pesanan Terbaru</h3>
        </div>
        <a href="{{ route('admin.orders') }}" class="btn" style="padding:7px 14px; font-size:12.5px;">
            Semua Pesanan &rarr;
        </a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Customer</th>
                    <th>Toko</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recent as $o)
                    <tr>
                        <td><code style="background:#f1f5f9; padding:3px 7px; border-radius:6px; font-weight:700;">{{ $o->kode_pesanan }}</code></td>
                        <td style="font-weight:600;">{{ $o->user->nama ?? '-' }}</td>
                        <td>{{ $o->toko->nama_toko ?? '-' }}</td>
                        <td style="font-weight:700; color:var(--primary);">Rp {{ number_format($o->total_harga, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $statusColors = [
                                    'selesai' => 'background:#dcfce7; color:#15803d',
                                    'diproses' => 'background:#fef3c7; color:#b45309',
                                    'menunggu' => 'background:#f1f5f9; color:#475569',
                                    'dibatalkan' => 'background:#fee2e2; color:#b91c1c'
                                ];
                                $color = $statusColors[strtolower($o->status)] ?? 'background:#edf4ff; color:#1e40af';
                            @endphp
                            <span class="badge" style="{{ $color }}; text-transform:capitalize;">
                                {{ $o->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:30px; color:var(--text-muted);">
                            Belum ada pesanan yang masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
