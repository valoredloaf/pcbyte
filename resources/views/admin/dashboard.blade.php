@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="admin-h1">Dashboard</h1>
    <p class="admin-sub">Overview of orders, services, and billing.</p>

    <div class="stat-grid">
        <div class="panel stat"><span>Orders today</span><strong>0</strong></div>
        <div class="panel stat"><span>Pending repairs</span><strong>0</strong></div>
        <div class="panel stat"><span>Unpaid bills</span><strong>0</strong></div>
        <div class="panel stat"><span>Active subscriptions</span><strong>0</strong></div>
    </div>

    <div class="admin-cols">
        <section>
            <h2 class="section-title">Recent orders</h2>
            <div class="panel table-wrap">
                <table>
                    <thead><tr><th>Order</th><th>Customer</th><th>Status</th></tr></thead>
                    <tbody><tr><td colspan="3" class="empty">No orders yet.</td></tr></tbody>
                </table>
            </div>
        </section>

        <section>
            <h2 class="section-title">Payments to verify</h2>
            <div class="panel table-wrap">
                <table>
                    <thead><tr><th>Reference</th><th>Amount</th><th>Method</th></tr></thead>
                    <tbody><tr><td colspan="3" class="empty">Nothing waiting.</td></tr></tbody>
                </table>
            </div>
        </section>
    </div>
@endsection