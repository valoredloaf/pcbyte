@extends('layouts.admin')

@section('title', 'Billing')

@section('content')
    <h1 class="admin-h1">Billing</h1>
    <p class="admin-sub">All bills. Record cash when a customer pays at the store or to a technician.</p>
    @include('partials.flash')

    <div class="filters">
        <a href="{{ route('admin.billing') }}" class="{{ ! $status ? 'active' : '' }}">All</a>
        @foreach (['unpaid', 'overdue', 'pending_verification', 'paid'] as $s)
            <a href="{{ route('admin.billing', ['status' => $s]) }}" class="{{ $status === $s ? 'active' : '' }}">{{ \Illuminate\Support\Str::headline($s) }}</a>
        @endforeach
    </div>

    <div class="panel table-wrap">
        <table>
            <thead><tr><th>Invoice</th><th>Customer</th><th>Description</th><th>Amount</th><th>Due</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($bills as $b)
                    <tr>
                        <td>{{ $b->invoiceNumber() }}</td>
                        <td>{{ $b->user?->name }}</td>
                        <td>{{ $b->description }}</td>
                        <td>&#8369; {{ number_format($b->amount, 2) }}</td>
                        <td>{{ $b->due_date->format('M d, Y') }}</td>
                        <td><span class="badge badge-{{ $b->status }}">{{ \Illuminate\Support\Str::headline($b->status) }}</span></td>
                        <td>
                            @if ($b->status !== 'paid')
                                <form method="POST" action="{{ route('admin.billing.cash', $b) }}" onsubmit="return confirm('Record cash payment for {{ $b->invoiceNumber() }}?')">
                                    @csrf
                                    <button class="btn-sm" type="submit">Cash received</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">No bills.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $bills->links('partials.pager') }}

    <h2 class="section-title" style="margin:28px 0 12px">Subscriptions</h2>
    <div class="panel table-wrap">
        <table>
            <thead><tr><th>Customer</th><th>Plan</th><th>Monthly</th><th>Since</th><th>Next bill</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($subscriptions as $s)
                    <tr>
                        <td>{{ $s->user?->name }}</td>
                        <td>{{ $s->plan?->name }}</td>
                        <td>&#8369; {{ number_format($s->monthlyAmount(), 2) }}</td>
                        <td>{{ $s->start_date?->format('M d, Y') }}</td>
                        <td>{{ $s->next_billing_date?->format('M d, Y') }}</td>
                        <td><span class="badge badge-{{ $s->status }}">{{ \Illuminate\Support\Str::headline($s->status) }}</span></td>
                        <td>
                            @if (in_array($s->status, ['active', 'overdue']))
                                <form method="POST" action="{{ route('admin.subscriptions.status', $s) }}" onsubmit="return confirm('Suspend this subscription?')">
                                    @csrf
                                    <button class="btn-sm danger" name="status" value="suspended">Suspend</button>
                                </form>
                            @elseif ($s->status === 'suspended')
                                <form method="POST" action="{{ route('admin.subscriptions.status', $s) }}">
                                    @csrf
                                    <button class="btn-sm" name="status" value="active">Reactivate</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">No subscriptions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection