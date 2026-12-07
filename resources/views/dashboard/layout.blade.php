<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Jamkat Technology administration dashboard.')">
    <title>@yield('title', 'Dashboard') | Jamkat Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.468.0/lucide.min.css">
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">

    <style>
        :root {
            --admin-sidebar: #101d2d;
            --admin-sidebar-soft: #17283d;
            --admin-ink: #172536;
            --admin-muted: #718096;
            --admin-line: #e5eaf0;
            --admin-paper: #f5f7fa;
            --admin-white: #fff;
            --admin-orange: #ed861b;
            --admin-orange-soft: #fff3e6;
            --admin-green: #21845b;
            --admin-red: #bd4b4b;
            --admin-radius: 8px;
            --sidebar-w: 248px;
            --admin-shadow: 0 1px 2px rgba(16,29,45,.04), 0 5px 18px rgba(16,29,45,.035);
        }

        * { box-sizing: border-box; }
        html { min-height: 100%; }
        body {
            margin: 0;
            background: var(--admin-paper) !important;
            color: var(--admin-ink);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            overflow-x: hidden;
        }
        a { text-decoration: none; }
        button, input, select, textarea { font: inherit; }

        .dash-sidebar {
            position: fixed; inset: 0 auto 0 0; width: var(--sidebar-w);
            display: flex; flex-direction: column; z-index: 60;
            color: #d5deea; background: var(--admin-sidebar);
            border-right: 1px solid rgba(255,255,255,.06);
            transition: transform .25s ease;
        }
        .dash-brand {
            min-height: 82px; display: flex; align-items: center; gap: 12px;
            padding: 17px 22px; border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .dash-brand img { width: 42px; height: 42px; object-fit: contain; }
        .dash-brand strong {
            display: block; color: #fff; font: 800 15px 'Manrope', sans-serif;
            letter-spacing: .7px;
        }
        .dash-brand small {
            display: block; margin-top: 3px; color: #8494a9;
            font-size: 9px; font-weight: 700; letter-spacing: 1.45px;
        }
        .dash-nav { flex: 1; overflow-y: auto; padding: 22px 13px; }
        .dash-nav .nav-label {
            padding: 8px 12px 9px; color: #71839a; font-size: 10px;
            font-weight: 700; letter-spacing: 1.25px; text-transform: uppercase;
        }
        .dash-nav a {
            min-height: 42px; display: flex; align-items: center; gap: 12px;
            margin: 2px 0; padding: 9px 12px; border-radius: 6px;
            color: #b8c4d3; font-size: 13px; font-weight: 600;
            transition: background .18s ease, color .18s ease;
        }
        .dash-nav a .ic {
            width: 19px; height: 19px; display: inline-grid; place-items: center;
            color: #8294aa; font-size: 14px; flex: 0 0 19px;
        }
        .dash-nav a:hover { background: rgba(255,255,255,.065); color: #fff; }
        .dash-nav a:hover .ic { color: #fff; }
        .dash-nav a.active {
            color: #fff; background: rgba(237,134,27,.16);
            box-shadow: inset 3px 0 0 var(--admin-orange);
        }
        .dash-nav a.active .ic { color: #f4a34e; }
        .dash-nav a.back {
            margin-top: 22px; border: 1px solid rgba(255,255,255,.13);
            color: #c6d0dc;
        }

        .dash-main { min-height: 100vh; margin-left: var(--sidebar-w); }
        .dash-top {
            position: sticky; top: 0; z-index: 50; height: 68px;
            display: flex; align-items: center; justify-content: space-between;
            gap: 16px; padding: 0 30px; background: #fff;
            border-bottom: 1px solid var(--admin-line);
        }
        .dash-top h4 {
            margin: 0; color: var(--admin-ink);
            font: 700 15px 'Manrope', sans-serif;
        }
        .dash-top .user { display: flex; align-items: center; gap: 11px; color: #596779; font-size: 12px; font-weight: 600; }
        .dash-avatar {
            width: 34px; height: 34px; display: grid; place-items: center;
            border-radius: 50%; background: #f1f3f6; color: #26364a;
            border: 1px solid #e5e9ef; font-size: 11px; font-weight: 800;
        }
        .dash-content {
            width: 100%; max-width: 1600px; margin: 0 auto;
            padding: 30px; overflow-x: hidden;
        }
        .dash-menu-btn {
            display: none; padding: 5px; border: 0; background: transparent;
            color: var(--admin-ink); font-size: 22px; cursor: pointer;
        }
        .dash-overlay { display: none; position: fixed; inset: 0; background: rgba(5,14,28,.52); z-index: 55; }

        /* Shared page components */
        .page-head {
            display: flex; align-items: flex-end; justify-content: space-between;
            gap: 16px; margin-bottom: 24px; flex-wrap: wrap;
        }
        .page-head h2 { margin: 0 0 5px; color: var(--admin-ink); font: 700 22px 'Manrope', sans-serif; }
        .page-head p { margin: 0; color: var(--admin-muted); font-size: 13px; }
        .toolbar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px; }
        .toolbar input, .toolbar select {
            min-width: 190px; padding: 10px 13px; border: 1px solid var(--admin-line);
            border-radius: 6px; background: #fff; color: var(--admin-ink); font-size: 13px;
        }
        .cat-grid { display: grid; grid-template-columns: repeat(4,minmax(0,1fr)); gap: 14px; }
        .cat-card { text-align: left; }
        .cat-card .cat-count { color: var(--admin-muted); font-size: 12px; font-weight: 600; }

        .panel, .card {
            min-width: 0; background: #fff; border: 1px solid var(--admin-line);
            border-radius: var(--admin-radius); box-shadow: var(--admin-shadow);
        }
        .panel { padding: 21px 22px; overflow: hidden; }
        .panel-head {
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px; margin-bottom: 17px;
        }
        .panel-head h3 { margin: 0; color: var(--admin-ink); font: 700 14px 'Manrope',sans-serif; }
        .panel-head a { color: #bd6815; font-size: 12px; font-weight: 700; }
        .panel-head a:hover { color: #8e4b0c; text-decoration: underline; }

        .dash-table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
        .dash-table th {
            padding: 10px 11px; border-bottom: 1px solid var(--admin-line);
            color: #78869a; text-align: left; text-transform: uppercase;
            letter-spacing: .65px; font-size: 10px; font-weight: 700; white-space: nowrap;
        }
        .dash-table td { padding: 12px 11px; border-bottom: 1px solid #edf0f4; color: #354457; }
        .dash-table tbody tr:last-child td { border-bottom: 0; }
        .dash-table tbody tr:hover { background: #fafbfd; }
        .dash-table td strong { color: var(--admin-ink); font-weight: 700; }
        .muted { color: var(--admin-muted) !important; }

        .badge {
            display: inline-flex; align-items: center; padding: 4px 8px;
            border-radius: 4px; font-size: 10px; font-weight: 700;
            letter-spacing: .1px; white-space: nowrap;
        }
        .badge-paid { background: #eaf5ef; color: #26764f; }
        .badge-pending { background: #fff3e4; color: #a65c0d; }
        .badge-cancelled { background: #fbeeee; color: #ad4545; }

        .dash-modal {
            display: none; position: fixed; inset: 0; z-index: 80;
            padding: 20px; overflow-y: auto; background: rgba(5,14,28,.58);
        }
        .dash-modal.open { display: grid; place-items: center; }
        .modal-box {
            width: min(560px,100%); overflow: hidden; background: #fff;
            border: 1px solid var(--admin-line); border-radius: 9px;
            box-shadow: 0 20px 60px rgba(0,0,0,.18);
        }
        .modal-box .modal-head {
            display: flex; align-items: center; justify-content: space-between;
            padding: 17px 21px; border-bottom: 1px solid var(--admin-line);
        }
        .modal-box .modal-head h3 { margin: 0; color: var(--admin-ink); font: 700 16px 'Manrope',sans-serif; }
        .modal-close { border: 0; background: transparent; color: var(--admin-muted); font-size: 22px; cursor: pointer; }
        .modal-body { max-height: 70vh; overflow-y: auto; padding: 21px; }
        .form-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 14px; }
        .field label { display: block; margin-bottom: 6px; color: #465568; font-size: 12px; font-weight: 700; }
        .field input, .field select, .field textarea {
            width: 100%; padding: 10px 12px; border: 1px solid #dce3eb;
            border-radius: 6px; background: #fff; color: var(--admin-ink); font-size: 13px;
        }
        .field.full { grid-column: 1/-1; }
        .modal-foot { display: flex; justify-content: flex-end; gap: 9px; padding: 15px 21px; border-top: 1px solid var(--admin-line); background: #fafbfd; }
        .btn-sm { padding: 8px 13px; font-size: 12px; }

        @media (max-width: 1100px) {
            :root { --sidebar-w: 228px; }
            .dash-content { padding: 25px 22px; }
            .cat-grid { grid-template-columns: repeat(3,minmax(0,1fr)); }
        }
        @media (max-width: 991px) {
            .dash-sidebar { transform: translateX(-100%); }
            .dash-sidebar.show { transform: translateX(0); }
            .dash-overlay.show { display: block; }
            .dash-main { margin-left: 0; }
            .dash-menu-btn { display: inline-flex; }
        }
        @media (max-width: 640px) {
            .dash-top { height: 60px; padding: 0 16px; }
            .dash-top .user > span { display: none; }
            .dash-content { padding: 21px 15px 40px; }
            .cat-grid, .form-grid { grid-template-columns: 1fr; }
            .field.full { grid-column: auto; }
            .panel { padding: 17px 15px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="dash-overlay" id="dashOverlay"></div>

    <aside class="dash-sidebar" id="dashSidebar">
        <div class="dash-brand">
            <img src="{{ asset('assets/jamkat-logo.png') }}" alt="Jamkat logo">
            <span>
                <strong>JAMKAT</strong>
                <small>ADMINISTRATION</small>
            </span>
        </div>

        <nav class="dash-nav" aria-label="Admin navigation">
            <div class="nav-label">Workspace</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="ic">▦</span> Dashboard
            </a>

            <div class="nav-label" style="margin-top:20px;">Management</div>
            <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}"><span class="ic">♙</span> Customers</a>
            <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><span class="ic">▤</span> Orders</a>
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><span class="ic">◇</span> Products</a>
            <a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}"><span class="ic">⌘</span> Services</a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><span class="ic">▧</span> Categories</a>
            <a href="{{ route('admin.training.courses.index') }}" class="{{ request()->routeIs('admin.training.courses.*') ? 'active' : '' }}"><span class="ic">▣</span> Training Courses</a>

            <a href="{{ route('home') }}" class="back"><span class="ic">↗</span> Back to website</a>
        </nav>
    </aside>

    <main class="dash-main">
        <header class="dash-top">
            <div style="display:flex;align-items:center;gap:13px;">
                <button class="dash-menu-btn" id="dashMenuBtn" type="button" aria-label="Open navigation" aria-controls="dashSidebar">☰</button>
                <h4>@yield('page-title', 'Dashboard')</h4>
            </div>
            <div class="user">
                <span>Jamkat Admin</span>
                <div class="dash-avatar" aria-label="Jamkat Admin">JA</div>
            </div>
        </header>

        <div class="dash-content">
            @yield('content')
        </div>
    </main>

    @stack('modals')

    <script>
        (function () {
            const sidebar = document.getElementById('dashSidebar');
            const overlay = document.getElementById('dashOverlay');
            const button = document.getElementById('dashMenuBtn');

            function closeMenu() {
                sidebar?.classList.remove('show');
                overlay?.classList.remove('show');
            }
            function toggleMenu() {
                sidebar?.classList.toggle('show');
                overlay?.classList.toggle('show');
            }

            button?.addEventListener('click', toggleMenu);
            overlay?.addEventListener('click', closeMenu);
            window.addEventListener('resize', function () {
                if (window.innerWidth > 991) closeMenu();
            });

            document.querySelectorAll('[data-modal-open]').forEach(function (trigger) {
                trigger.addEventListener('click', function () {
                    const modal = document.getElementById(trigger.dataset.modalOpen);
                    if (modal) modal.classList.add('open');
                });
            });
            document.querySelectorAll('[data-modal-close]').forEach(function (trigger) {
                trigger.addEventListener('click', function () {
                    trigger.closest('.dash-modal')?.classList.remove('open');
                });
            });
            document.querySelectorAll('.dash-modal').forEach(function (modal) {
                modal.addEventListener('click', function (event) {
                    if (event.target === modal) modal.classList.remove('open');
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
