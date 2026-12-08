<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PCByte')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/extra.css') }}">
</head>
<body>
    @auth
        @php
            $dueSoon = \App\Models\Bill::where('user_id', auth()->id())
                ->whereIn('status', ['unpaid', 'overdue'])
                ->whereDate('due_date', '<=', now()->addDays(5))
                ->count();
            $cartCount = array_sum(session('cart', []));
        @endphp

        <header class="nav">
            <a class="brand" href="{{ route('home') }}">PCByte</a>

            <nav class="nav-links" aria-label="Main">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Services</a>
                <a href="{{ route('bills') }}" class="{{ request()->routeIs('bills') ? 'active' : '' }}">Bills</a>
                <a href="{{ route('history') }}" class="{{ request()->routeIs('history') ? 'active' : '' }}">History</a>
                <a href="{{ route('cart') }}" class="nav-cart {{ request()->routeIs('cart') ? 'active' : '' }}">Cart @if ($cartCount)<span class="nav-count">{{ $cartCount }}</span>@endif</a>
                @if (auth()->user()->role === 'technician')
                    <a href="{{ route('technician.jobs') }}">My jobs</a>
                @endif
            </nav>

            <form class="nav-logout" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Log out</button>
            </form>
        </header>

        @if ($dueSoon > 0 && ! request()->routeIs('bills'))
            <div class="alert-due">
                You have {{ $dueSoon }} bill{{ $dueSoon > 1 ? 's' : '' }} due soon or overdue.
                <a href="{{ route('bills') }}">Pay now</a>
            </div>
        @endif
    @endauth

    <main>
        @yield('content')
    </main>
</body>
</html>