@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
    <h1 class="admin-h1">Reports</h1>
    <p class="admin-sub">Money received and activity for a date range.</p>

    <form class="report-range" method="GET" action="{{ route('admin.reports') }}">
        <div><label for="from">From</label><input id="from" type="date" name="from" value="{{ $from }}"></div>
        <div><label for="to">To</label><input id="to" type="date" name="to" value="{{ $to }}"></div>
        <button class="btn-sm" type="submit">Show</button>
        <a class="btn-sm ghost" href="{{ route('admin.reports.export', ['from' => $from, 'to' => $to]) }}">Download CSV</a>
    </form>

    <div class="stat-grid">
        <div class="panel stat"><span>Cash received</span><strong>&#8369; {{ number_format($cash, 2) }}</strong></div>
        <div class="panel stat"><span>GCash received</span><strong>&#8369; {{ number_format($gcash, 2) }}</strong></div>
        <div class="panel stat"><span>Total received</span><strong>&#8369; {{ number_format($cash + $gcash, 2) }}</strong></div>
        <div class="panel stat"><span>Orders</span><strong>{{ $orders }}</strong></div>
        <div class="panel stat"><span>Service requests</span><strong>{{ $requests }}</strong></div>
        <div class="panel stat"><span>Coins harvested</span><strong>&#8369; {{ number_format($harvest, 2) }}</strong></div>
        <div class="panel stat"><span>Outstanding bills (now)</span><strong>&#8369; {{ number_format($outstanding, 2) }}</strong></div>
        <div class="panel stat"><span>Overdue bills (now)</span><strong>{{ $overdue }}</strong></div>
    </div>
@endsection