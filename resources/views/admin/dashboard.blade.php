@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="admin-h1">Dashboard</h1>
    <p class="admin-sub">Overview of orders, services, and billing.</p>
    @include('partials.flash')

    <div class="stat-grid">
        <div class="panel stat"><span>Orders today</span><strong>{{ $ordersToday }}</strong></div>
        <div class="panel stat"><span>Pending requests</span><strong>{{ $pendingRepairs }}</strong></div>
        <div class="panel stat"><span>Unpaid bills</span><strong>{{ $unpaidBills }}</strong></div>
        <div class="panel stat"><span>Active subscriptions</span><strong>{{ $activeSubs }}</strong></div>
    </div>

    <div class="admin-cols">
        <section>
            <h2 class="section-title">Recent orders</h2>
            <div class="panel table-wrap">
                <table>
                    <thead><tr><th>Order</th><th>Customer</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($recentOrders as $o)
                            <tr>
                                <td><a href="{{ route('admin.orders') }}">#{{ $o->id }}</a></td>
                                <td>{{ $o->user?->name }}</td>
                                <td><span class="badge badge-{{ $o->status }}">{{ \Illuminate\Support\Str::headline($o->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="empty">No orders yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <h2 class="section-title">Payments to verify</h2>
            <div class="panel table-wrap">
                <table>
                    <thead><tr><th>Reference</th><th>Amount</th><th>Method</th></tr></thead>
                    <tbody>
                        @forelse ($toVerify as $p)
                            <tr>
                                <td><a href="{{ route('admin.payments') }}">{{ $p->reference_number }}</a></td>
                                <td>&#8369; {{ number_format($p->amount, 2) }}</td>
                                <td>{{ strtoupper($p->method) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="empty">Nothing waiting.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection