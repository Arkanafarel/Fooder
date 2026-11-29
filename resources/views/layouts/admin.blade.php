<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'Dashboard' }} — FoodOrder Admin Center</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/sidebarSeller.css') }}">
    <link rel="stylesheet" href="{{ asset('css/menuSeller.css') }}">
    <style>
        :root {
            --primary: #ff642f;
            --primary-hover: #ea580c;
            --primary-soft: #fff0eb;
            --text-main: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;
            --m: #64748b;
            --c: #ff642f;
            --border-color: #eef2f6;
        }
        .admin-orange-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
            padding: 16px 24px 32px 24px;
            width: 100%;
            min-height: calc(100vh - 64px);
            background: var(--color-primary, #ff642f);
            box-sizing: border-box;
        }
        .admin-orange-container > * {
            width: 100%;
        }
        .card {
            background: #ffffff;
            border-radius: 14px;
            padding: 22px 24px;
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
            margin-bottom: 0;
        }
        .grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 20px;
            width: 100%;
        }
        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #eef2f6;
            border-radius: 10px;
        }
        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13.5px;
        }
        .table th {
            text-align: left;
            padding: 12px 16px;
            color: var(--text-muted);
            font-weight: 700;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border-color);
            background: #f8fafc;
            white-space: nowrap;
        }
        .table th:not(:last-child),
        .table td:not(:last-child) {
            border-right: 1px solid #eef2f6;
        }
        .table td {
            text-align: left;
            padding: 13px 16px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-body);
            vertical-align: middle;
        }
        .table tr:last-child td { border-bottom: none; }
        .table tbody tr:hover td { background: #fffaf8; }
        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            line-height: 1;
            font-weight: 600;
        }
        .table-actions {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 72px;
            height: 32px;
            padding: 0 12px;
            border-radius: 6px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            box-sizing: border-box;
            transition: all 0.15s ease;
        }
        .btn {
            background: var(--primary);
            color: #ffffff;
            border: 0;
            border-radius: 8px;
            padding: 9px 16px;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .btn:hover { background: var(--primary-hover); }
        .btn-secondary {
            background: #f8fafc;
            color: var(--text-main);
            border: 1px solid #e2e8f0;
        }
        .btn-secondary:hover {
            background: #fff7ed;
            border-color: #fed7aa;
            color: var(--primary);
        }
        .input {
            padding: 9px 13px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13.5px;
            color: var(--text-main);
            background: #ffffff;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 100, 47, 0.14);
        }
        .danger {
            color: #dc2626;
            background: #fee2e2;
            border: 0;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
            padding: 8px 12px;
            border-radius: 8px;
            transition: background 0.15s ease;
        }
        .danger:hover { background: #fecaca; }
        .Sidebar {
            border-right: 1px solid #eef2f6;
            overflow: hidden;
        }
        .sidebar-top {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-height: 0;
        }
        .side-nav {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding-right: 4px;
        }
        .MainWrapper {
            background: var(--color-primary, #ff642f);
        }
        .topbar {
            background: #ffffff;
            margin: 16px 24px 0 24px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
            transition: background 0.2s ease, backdrop-filter 0.2s ease, box-shadow 0.2s ease;
        }
        .topbar.scrolled {
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
        }
        @media (max-width: 900px) {
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="Layout">
        <aside class="Sidebar">
            <div class="sidebar-top">
                <a href="{{ route('admin.dashboard') }}" class="brand">
                    <span class="brand-logo-text">FOODER</span>
                    <div class="brand-details">
                        <span class="brand-title-sub">FoodOrder</span>
                        <span class="brand-subtitle-sub">ADMIN CENTER</span>
                    </div>
                </a>

                <div class="menu-section-label">MENU ADMIN</div>

                <nav class="side-nav">
                    @php
                        $monitoringGroupActive = request()->routeIs('admin.orders*', 'admin.payments*', 'admin.queues*', 'admin.stock-history*');
                        $unreadFeedback = \App\Models\Feedback::where('status', 'baru')->count();
                    @endphp

                    <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <div class="side-nav-content">
                            <span class="side-nav-icon"><i class="fa-solid fa-shapes"></i></span>
                            <span>Dashboard</span>
                        </div>
                    </a>

                    <a class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users') }}">
                        <div class="side-nav-content">
                            <span class="side-nav-icon"><i class="fa-solid fa-users"></i></span>
                            <span>Pengguna</span>
                        </div>
                    </a>

                    <a class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}" href="{{ route('admin.categories') }}">
                        <div class="side-nav-content">
                            <span class="side-nav-icon"><i class="fa-solid fa-tags"></i></span>
                            <span>Kategori</span>
                        </div>
                    </a>

                    <a class="{{ request()->routeIs('admin.stores*') ? 'active' : '' }}" href="{{ route('admin.stores') }}">
                        <div class="side-nav-content">
                            <span class="side-nav-icon"><i class="fa-solid fa-store"></i></span>
                            <span>Toko &amp; Kantin</span>
                        </div>
                    </a>

                    <a class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}" href="{{ route('admin.products') }}">
                        <div class="side-nav-content">
                            <span class="side-nav-icon"><i class="fa-solid fa-bowl-food"></i></span>
                            <span>Produk Menu</span>
                        </div>
                    </a>

                    <a class="{{ request()->routeIs('admin.feedback*') ? 'active' : '' }}" href="{{ route('admin.feedback') }}">
                        <div class="side-nav-content" style="justify-content:space-between;">
                            <span style="display:flex;align-items:center;gap:8px;">
                                <span class="side-nav-icon"><i class="fa-solid fa-comments"></i></span>
                                <span>Feedback</span>
                            </span>
                            @if($unreadFeedback > 0)
                                <span style="background:#ff642f;color:#fff;font-size:11px;font-weight:700;border-radius:999px;padding:1px 7px;min-width:20px;text-align:center;line-height:18px;">
                                    {{ $unreadFeedback > 99 ? '99+' : $unreadFeedback }}
                                </span>
                            @endif
                        </div>
                    </a>

                    <div class="side-nav-group {{ $monitoringGroupActive ? 'open' : '' }}">
                        <button type="button" class="side-nav-group-toggle {{ $monitoringGroupActive ? 'active' : '' }}" aria-expanded="{{ $monitoringGroupActive ? 'true' : 'false' }}" aria-controls="admin-monitoring-links">
                            <span class="side-nav-content">
                                <span class="side-nav-icon"><i class="fa-solid fa-chart-line"></i></span>
                                <span>Monitoring</span>
                            </span>
                            <i class="fa-solid fa-chevron-down side-nav-group-chevron" aria-hidden="true"></i>
                        </button>
                        <div class="side-nav-submenu" id="admin-monitoring-links" {{ $monitoringGroupActive ? '' : 'hidden' }}>
                            <a class="side-nav-subitem {{ request()->routeIs('admin.orders*') ? 'active' : '' }}" href="{{ route('admin.orders') }}">
                                <i class="fa-solid fa-receipt" aria-hidden="true"></i>
                                <span>Pesanan</span>
                            </a>
                            <a class="side-nav-subitem {{ request()->routeIs('admin.payments*') ? 'active' : '' }}" href="{{ route('admin.payments') }}">
                                <i class="fa-solid fa-credit-card" aria-hidden="true"></i>
                                <span>Pembayaran</span>
                            </a>
                            <a class="side-nav-subitem {{ request()->routeIs('admin.queues*') ? 'active' : '' }}" href="{{ route('admin.queues') }}">
                                <i class="fa-solid fa-list-ol" aria-hidden="true"></i>
                                <span>Antrean</span>
                            </a>
                            <a class="side-nav-subitem {{ request()->routeIs('admin.stock-history*') ? 'active' : '' }}" href="{{ route('admin.stock-history') }}">
                                <i class="fa-solid fa-boxes-stacked" aria-hidden="true"></i>
                                <span>Histori Stok</span>
                            </a>
                        </div>
                    </div>
                </nav>
            </div>

            <div class="side-footer">
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-sidebar-logout">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="MainWrapper">
            <header class="topbar">
                <div class="topbar-left">
                    <span class="topbar-merchant-title">Panel Administrator</span>
                </div>

                <div class="topbar-right">
                    <div class="user-profile-pill">
                        <div class="user-avatar-circle">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <div class="user-meta-info">
                            <span class="user-store-name">{{ auth()->user()?->nama ?? 'Administrator' }}</span>
                            <span class="user-role-tag">ADMIN</span>
                        </div>
                    </div>
                </div>
            </header>

            <main class="MainContent main-content-orange">
                <div class="admin-orange-container">
                    @if(session('ok'))
                        <div class="flash" role="status" aria-live="polite" style="margin-bottom:0;">
                            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                            <span>{{ session('ok') }}</span>
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="flash flash-error" role="alert" aria-live="assertive" style="margin-bottom:0;">
                            <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    @if(!request()->routeIs('admin.dashboard'))
                        <div class="dashboard-header-card" style="margin-bottom:0;">
                            <h1 class="dashboard-header-title">{{ $title ?? 'Statistik Admin' }}</h1>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        document.querySelectorAll('.flash').forEach(function (alert) {
            window.setTimeout(function () {
                alert.classList.add('flash-dismissed');
                window.setTimeout(function () {
                    alert.remove();
                }, 220);
            }, 3500);
        });

        document.querySelectorAll('.side-nav-group-toggle').forEach(function (toggle) {
            toggle.addEventListener('click', function () {
                const expanded = toggle.getAttribute('aria-expanded') === 'true';
                const submenu = document.getElementById(toggle.getAttribute('aria-controls'));
                toggle.setAttribute('aria-expanded', String(!expanded));
                toggle.closest('.side-nav-group').classList.toggle('open', !expanded);
                submenu.hidden = expanded;
            });
        });

        const topbar = document.querySelector('.topbar');
        if (topbar) {
            window.addEventListener('scroll', function () {
                topbar.classList.toggle('scrolled', window.scrollY > 10);
            }, { passive: true });
        }
    </script>
</body>
</html>
