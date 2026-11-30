@extends('layouts.app')

@section('title', 'PCByte | My Dashboard')

@section('content')
    <div class="dash">
        <aside class="dash-side">
            <div class="dash-avatar">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="9" r="4.2"/><path d="M3.5 21c.6-4.6 4.2-7 8.5-7s7.9 2.4 8.5 7z"/></svg>
            </div>
            <p class="dash-label">Dashboard Selection</p>
            <nav class="dash-menu" aria-label="Dashboard sections">
                <a href="#orders">Current Orders</a>
                <a href="#requests">Requests</a>
                <a href="#billings">Billings</a>
            </nav>
        </aside>

        <div class="dash-main">
            <section id="orders">
                <h2 class="section-title">Current Orders</h2>
                <div class="panel table-wrap">
                    <table>
                        <thead>
                            <tr><th>Order</th><th>Items</th><th>Pickup / Delivery</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <tr><td colspan="4" class="empty">No current orders yet.</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="requests">
                <h2 class="section-title">Requests</h2>
                <div class="panel table-wrap">
                    <table>
                        <thead>
                            <tr><th>Type</th><th>Date</th><th>Address</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <tr><td colspan="4" class="empty">No requests yet.</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="billings">
                <h2 class="section-title">Billings</h2>
                <div class="panel table-wrap">
                    <table>
                        <thead>
                            <tr><th>Bill</th><th>Due date</th><th>Amount</th><th>Status</th><th></th></tr>
                        </thead>
                        <tbody>
                            <tr><td colspan="5" class="empty">No bills yet.</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection
