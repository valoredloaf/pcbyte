@extends('layouts.app')

@section('title', 'PCByte | History')

@section('content')
    <div class="container narrow">
        <div class="history-head">
            <form method="GET" action="{{ route('history') }}">
                <label class="select-title">
                    <select name="type" aria-label="Filter history" onchange="this.form.submit()">
                        <option value="all" @selected($filter === 'all')>History</option>
                        <option value="orders" @selected($filter === 'orders')>Orders</option>
                        <option value="repairs" @selected($filter === 'repairs')>Repairs and services</option>
                        <option value="billings" @selected($filter === 'billings')>Billings</option>
                    </select>
                </label>
            </form>
        </div>

        <div class="panel history-list">
            @forelse ($rows as $r)
                <div class="history-row">
                    <div>
                        <strong>{{ $r['title'] }}</strong>
                        <span class="date">{{ $r['date']->format('M d, Y') }}</span>
                        <span class="detail">{{ $r['detail'] }}</span>
                    </div>
                    <div class="right">
                        @if ($r['amount'])<div>&#8369; {{ number_format($r['amount'], 2) }}</div>@endif
                        <span class="badge badge-{{ $r['status'] }}">{{ \Illuminate\Support\Str::headline($r['status']) }}</span>
                    </div>
                </div>
            @empty
                <div class="history-row"><span>Nothing here yet.</span></div>
            @endforelse
        </div>
    </div>
@endsection