<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | PCByte</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/extra.css') }}">
</head>
<body class="admin-body">
    @php
        $isTech = auth()->user()->role === 'technician';
        $links = $isTech ? ['technician.jobs' => 'My jobs'] : [
            'admin.dashboard'   => 'Dashboard',
            'admin.products'    => 'Products',
            'admin.orders'      => 'Orders',
            'admin.repairs'     => 'Repairs',
            'admin.pisowifi'    => 'PisoWiFi',
            'admin.billing'     => 'Billing',
            'admin.payments'    => 'Payments',
            'admin.technicians' => 'Technicians',
            'admin.reports'     => 'Reports',
        ];
    @endphp

    <div class="admin-shell">
        <header class="admin-topbar">
            <button class="menu-btn" type="button" id="menu-btn" aria-label="Open menu" aria-controls="admin-sidebar" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <span class="admin-topbar-title">PCByte Admin</span>
        </header>

        <aside class="admin-sidebar" id="admin-sidebar">
            <a class="admin-brand" href="{{ $isTech ? route('technician.jobs') : route('admin.dashboard') }}">

            <nav class="admin-nav" aria-label="Admin">
                @foreach ($links as $routeName => $label)
                    <a href="{{ route($routeName) }}" class="{{ request()->routeIs($routeName) ? 'active' : '' }}">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="admin-user">
                <div class="admin-user-name">{{ auth()->user()->name }}</div>
                {{ $isTech ? 'Technician' : 'Administrator' }}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout" type="submit">Log out</button>
                </form>
            </div>
        </aside>

        <div class="admin-overlay" id="admin-overlay"></div>

        <main class="admin-main">
            @yield('content')
        </main>
    </div>

    <script>
        (function () {
            var body = document.body;
            var btn = document.getElementById('menu-btn');
            var overlay = document.getElementById('admin-overlay');

            function setOpen(open) {
                body.classList.toggle('sidebar-open', open);
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            btn.addEventListener('click', function () {
                setOpen(!body.classList.contains('sidebar-open'));
            });
            overlay.addEventListener('click', function () { setOpen(false); });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') setOpen(false);
            });
        })();
    </script>
</body>
</html>