@extends('layouts.admin')

@section('title', $title)

@section('content')
    <h1 class="admin-h1">{{ $title }}</h1>
    <p class="admin-sub">
        @if ($route === 'admin.pisowifi')
            Installations, PisoWiFi repairs and harvests. Completing an installation starts the customer's subscription and first bill.
        @else
            In-store and home service repair requests.
        @endif
    </p>
    @include('partials.flash')

    <div class="filters">
        <a href="{{ route($route) }}" class="{{ ! $status ? 'active' : '' }}">All</a>
        @foreach (['pending', 'in_progress', 'completed', 'cancelled'] as $s)
            <a href="{{ route($route, ['status' => $s]) }}" class="{{ $status === $s ? 'active' : '' }}">{{ \Illuminate\Support\Str::headline($s) }}</a>
        @endforeach
    </div>

    <div class="panel table-wrap">
        <table>
            <thead><tr><th>Request</th><th>Customer</th><th>Details</th><th>Status</th><th>Assign and update</th></tr></thead>
            <tbody>
                @forelse ($requests as $r)
                    <tr>
                        <td>#{{ $r->id }}<br>{{ \Illuminate\Support\Str::headline($r->service_type) }}<br><span class="small">{{ $r->created_at->format('M d, g:i A') }}</span></td>
                        <td>{{ $r->user?->name }}<br><span class="small">{{ $r->user?->email }}</span></td>
                        <td>
                            @if ($r->plan_name){{ $r->plan_name }} (&#8369; {{ number_format($r->plan_price, 2) }})<br>@endif
                            {{ $r->address ?: 'In store' }}
                            @if ($r->instructions)<br><span class="small">{{ $r->instructions }}</span>@endif
                            @if ($r->harvestRecords->count())<br><span class="small">Harvested &#8369; {{ number_format($r->harvestRecords->sum('amount_collected'), 2) }}</span>@endif
                        </td>
                        <td><span class="badge badge-{{ $r->status }}">{{ \Illuminate\Support\Str::headline($r->status) }}</span></td>
                        <td>
                            @if ($r->status === 'completed')
                                <span class="small">Done{{ $r->technician ? ' by ' . $r->technician->name : '' }}</span>
                            @else
                                <form class="inline-form" method="POST" action="{{ route('admin.requests.update', $r) }}">
                                    @csrf
                                    <select name="status">
                                        @foreach (['pending', 'in_progress', 'completed', 'cancelled'] as $s)
                                            <option value="{{ $s }}" @selected($r->status === $s)>{{ \Illuminate\Support\Str::headline($s) }}</option>
                                        @endforeach
                                    </select>
                                    <select name="assigned_to">
                                        <option value="">No technician</option>
                                        @foreach ($technicians as $t)
                                            <option value="{{ $t->id }}" @selected($r->assigned_to === $t->id)>{{ $t->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="datetime-local" name="scheduled_at" value="{{ $r->scheduled_at?->format('Y-m-d\TH:i') }}">
                                    <button class="btn-sm" type="submit">Save</button>
                                </form>
                            @endif

                            @if ($r->service_type === 'pisowifi_harvest' && $r->status !== 'cancelled')
                                <form class="inline-form" method="POST" action="{{ route('admin.requests.harvest', $r) }}">
                                    @csrf
                                    <input type="number" step="0.01" min="0" name="amount_collected" placeholder="Coins collected" required>
                                    <button class="btn-sm ghost" type="submit">Record harvest</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">No requests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $requests->links('partials.pager') }}
@endsection