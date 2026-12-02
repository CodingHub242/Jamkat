<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="@yield('description', 'Jamkat Technology Home admin dashboard.')">

    <title>@yield('title', 'Dashboard') | Jamkat Admin</title>

    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">

    <style>
        :root {
            --sidebar-w: 260px;
        }

        body {
            background: var(--paper) !important;
            overflow-x: hidden;
        }

        /* ===== Sidebar shell (uses home palette) ===== */
        .dash-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--navy);
            color: #fff;
            z-index: 60;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, .08);
            transition: transform .3s var(--effect-ease, ease);
        }

        .dash-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 22px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .dash-brand img {
            width: 46px;
            height: 46px;
            object-fit: contain;
        }

        .dash-brand strong {
            display: block;
            font: 800 15px Manrope, sans-serif;
            letter-spacing: .4px;
        }

        .dash-brand small {
            display: block;
            color: #aeb9c8;
            font-size: 9px;
            letter-spacing: 1.4px;
        }

        .dash-nav {
            padding: 16px 14px;
            overflow-y: auto;
            flex: 1;
        }

        .dash-nav .nav-label {
            color: #6f7f93;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 6px 12px 10px;
        }

        .dash-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 13px;
            margin-bottom: 4px;
            border-radius: 12px;
            color: #c3cede;
            font-size: 13.5px;
            font-weight: 600;
            transition: .2s;
        }

        .dash-nav a .ic {
            width: 22px;
            height: 22px;
            display: grid;
            place-items: center;
            border-radius: 7px;
            background: rgba(255, 255, 255, .06);
            font-size: 13px;
        }

        .dash-nav a:hover {
            background: rgba(255, 255, 255, .08);
            color: #fff;
            transform: translateX(3px);
        }

        .dash-nav a.active {
            background: var(--orange);
            color: #111b29;
        }

        .dash-nav a.active .ic {
            background: rgba(17, 27, 41, .14);
        }

        .dash-nav a.back {
            margin-top: 18px;
            border: 1px solid rgba(255, 255, 255, .14);
        }

        /* ===== Main ===== */
        .dash-main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            transition: margin-left .3s var(--effect-ease, ease);
        }

        .dash-top {
            background: var(--navy);
            color: #fff;
            padding: 15px 26px;
            position: sticky;
            top: 0;
            z-index: 50;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            backdrop-filter: blur(12px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .dash-top h4 {
            margin: 0;
            font: 800 16px Manrope, sans-serif;
        }

        .dash-top .user {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #c3cede;
            font-size: 13px;
        }

        .dash-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--orange);
            color: #111b29;
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .dash-content {
            padding: 28px 26px 60px;
            max-width: calc(100vw - var(--sidebar-w));
            box-sizing: border-box;
            overflow-x: hidden;
        }

        .dash-menu-btn {
            display: none;
            background: transparent;
            border: 0;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
        }

        .dash-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(5, 14, 28, .5);
            z-index: 55;
        }

        /* ===== Stat cards ===== */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 26px;
        }

        @media (max-width: 1200px) {
            .stat-grid { grid-template-columns: repeat(3, 1fr); }
        }

        @media (max-width: 900px) {
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 600px) {
            .stat-grid { grid-template-columns: 1fr; }
        }

        .stat-card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 100px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 20px 24px;
            box-shadow: 0 7px 25px rgba(9, 25, 45, .045);
        }

        .stat-card .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .stat-card .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 19px;
            background: rgba(255, 138, 24, .13);
            color: var(--orange);
        }

        .stat-card .stat-trend {
            font-size: 11px;
            font-weight: 800;
            color: #1f9d55;
            background: rgba(31, 157, 85, .1);
            padding: 4px 9px;
            border-radius: 999px;
        }

        .stat-card .stat-value {
            font: 800 34px Manrope, sans-serif;
            letter-spacing: -1px;
            color: var(--ink);
            line-height: 1;
        }

        .stat-card .stat-label {
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            margin-top: 6px;
        }

        /* ===== Panels ===== */
        .dash-grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 18px;
            margin-bottom: 26px;
        }

        .panel {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 22px 24px;
            box-shadow: 0 7px 25px rgba(9, 25, 45, .045);
            max-width: 100%;
            overflow: hidden;
        }

        .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .panel-head h3 {
            margin: 0;
            font-size: 17px;
        }

        .panel-head a {
            font-size: 12px;
            font-weight: 800;
            color: var(--orange);
        }

        /* ===== Table ===== */
        .dash-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        .dash-table th {
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: var(--muted);
            padding: 10px 12px;
            border-bottom: 1px solid var(--line);
        }

        .dash-table td {
            padding: 13px 12px;
            border-bottom: 1px solid var(--line);
            color: var(--ink);
        }

        .dash-table tr:last-child td {
            border-bottom: 0;
        }

        .dash-table tbody tr:hover {
            background: var(--paper);
        }

        .badge {
            display: inline-block;
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
        }

        .badge-paid { background: rgba(31, 157, 85, .12); color: #1f9d55; }
        .badge-pending { background: rgba(255, 138, 24, .14); color: #c46a00; }
        .badge-cancelled { background: rgba(231, 76, 60, .12); color: #c0392b; }

        .muted { color: var(--muted); }

        /* ===== Page head ===== */
        .page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .page-head h2 {
            margin: 0 0 4px;
        }

        .page-head p {
            margin: 0;
            color: var(--muted);
        }

        /* ===== Toolbar / forms ===== */
        .toolbar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .toolbar input,
        .toolbar select {
            padding: 11px 15px;
            border: 1px solid var(--line);
            border-radius: 999px;
            font: inherit;
            font-size: 13px;
            background: #fff;
            min-width: 200px;
        }

        /* Category cards */
        .cat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .cat-card {
            text-align: left;
        }

        .cat-card .cat-count {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        /* Modal */
        .dash-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 80;
            background: rgba(5, 14, 28, .55);
            padding: 20px;
            overflow-y: auto;
        }

        .dash-modal.open {
            display: grid;
            place-items: center;
        }

        .modal-box {
            background: #fff;
            border-radius: var(--radius);
            width: min(560px, 100%);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .modal-box .modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 22px;
            border-bottom: 1px solid var(--line);
        }

        .modal-box .modal-head h3 {
            margin: 0;
            font-size: 17px;
        }

        .modal-close {
            background: transparent;
            border: 0;
            font-size: 22px;
            line-height: 1;
            color: var(--muted);
            cursor: pointer;
        }

        .modal-body {
            padding: 22px;
            max-height: 70vh;
            overflow-y: auto;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 6px;
        }

        .field input,
        .field select,
        .field textarea {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid var(--line);
            border-radius: 12px;
            font: inherit;
            font-size: 13.5px;
            background: #fff;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .modal-foot {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 16px 22px;
            border-top: 1px solid var(--line);
            background: var(--paper);
        }

        .btn-sm {
            padding: 9px 16px;
            font-size: 12px;
        }

        @media (max-width: 991px) {
            .dash-sidebar { transform: translateX(-100%); }
            .dash-sidebar.show { transform: translateX(0); }
            .dash-overlay.show { display: block; }
            .dash-main { margin-left: 0; }
            .dash-menu-btn { display: block; }
            .stat-grid { grid-template-columns: 1fr; }
            .dash-grid { grid-template-columns: 1fr; }
            .cat-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 640px) {
            .form-grid { grid-template-columns: 1fr; }
            .cat-grid { grid-template-columns: 1fr; }
            .dash-content { padding: 20px 16px 50px; }
        }
    </style>

    @stack('styles')
</head>
<body>

    <div class="dash-overlay" id="dashOverlay"></div>

    {{-- ===== Sidebar ===== --}}
    <aside class="dash-sidebar" id="dashSidebar">
        <div class="dash-brand">
            <img src="{{ asset('assets/jamkat-logo.png') }}" alt="Jamkat logo">
            <span>
                <strong>JAMKAT</strong>
                <small>ADMIN DASHBOARD</small>
            </span>
        </div>

        <nav class="dash-nav">
            <div class="nav-label">Overview</div>

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="ic">▤</span> Dashboard
            </a>

            <div class="nav-label" style="margin-top:14px;">Manage</div>

            <a href="{{ route('admin.customers.index') }}"
               class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                <span class="ic">◉</span> Customers
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <span class="ic">▤</span> Orders
            </a>

            <a href="{{ route('admin.products.index') }}"
               class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <span class="ic">⌁</span> Products
            </a>

            <a href="{{ route('admin.services.index') }}"
               class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <span class="ic">⚙</span> Services
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <span class="ic">▣</span> Categories
            </a>

            <a href="{{ route('admin.training.courses.index') }}"
               class="{{ request()->routeIs('admin.training.courses*') ? 'active' : '' }}">
                <span class="ic">⚒</span> Training Courses
            </a>

            <a href="{{ route('home') }}" class="back">
                <span class="ic">↩</span> Back to website
            </a>
        </nav>
    </aside>

    {{-- ===== Main ===== --}}
    <div class="dash-main">

        <header class="dash-top">
            <div style="display:flex;align-items:center;gap:14px;">
                <button class="dash-menu-btn" id="dashMenuBtn" aria-label="Open menu">☰</button>
                <h4>@yield('page-title', 'Dashboard')</h4>
            </div>

            <div class="user">
                <span>Jamkat Admin</span>
                <div class="dash-avatar">JA</div>
            </div>
        </header>

        <div class="dash-content">
            @yield('content')
        </div>
    </div>

    {{-- ===== Add modal (reusable shell) ===== --}}
    @stack('modals')

    <script>
        (function () {
            const sidebar = document.getElementById('dashSidebar');
            const overlay = document.getElementById('dashOverlay');
            const btn = document.getElementById('dashMenuBtn');

            function toggle() {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
            }

            if (btn) btn.addEventListener('click', toggle);
            if (overlay) overlay.addEventListener('click', toggle);

            // Modal open/close
            document.querySelectorAll('[data-modal-open]').forEach(function (b) {
                b.addEventListener('click', function () {
                    const m = document.getElementById(b.dataset.modalOpen);
                    if (m) m.classList.add('open');
                });
            });
            document.querySelectorAll('[data-modal-close]').forEach(function (b) {
                b.addEventListener('click', function () {
                    const m = b.closest('.dash-modal');
                    if (m) m.classList.remove('open');
                });
            });
            document.querySelectorAll('.dash-modal').forEach(function (m) {
                m.addEventListener('click', function (e) {
                    if (e.target === m) m.classList.remove('open');
                });
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>