@extends('layouts.admin')

@section('title', 'Payments')

@section('content')
    <h1 class="admin-h1">Payments</h1>
    <p class="admin-sub">Check each GCash reference and screenshot, then approve or reject.</p>
    @include('partials.flash')

    <div class="panel table-wrap">
        <table>
            <thead><tr><th>Date</th><th>Customer</th><th>Bill</th><th>Amount</th><th>Method</th><th>Reference</th><th>Screenshot</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($payments as $p)
                    <tr>
                        <td>{{ $p->created_at->format('M d, g:i A') }}</td>
                        <td>{{ $p->user?->name }}</td>
                        <td>{{ $p->bill?->invoiceNumber() }}<br><span class="small">{{ $p->bill?->description }}</span></td>
                        <td>&#8369; {{ number_format($p->amount, 2) }}</td>
                        <td>{{ strtoupper($p->method) }}</td>
                        <td>{{ $p->reference_number ?: '-' }}</td>
                        <td>@if ($p->screenshot_path)<a href="{{ asset('storage/' . $p->screenshot_path) }}" target="_blank" rel="noopener"><img class="shot" src="{{ asset('storage/' . $p->screenshot_path) }}" alt="GCash screenshot"></a>@else - @endif</td>
                        <td><span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span>@if ($p->notes)<br><span class="small">{{ $p->notes }}</span>@endif</td>
                        <td>
                            @if ($p->status === 'pending')
                                <form class="inline-form" method="POST" action="{{ route('admin.payments.approve', $p) }}">
                                    @csrf
                                    <button class="btn-sm" type="submit">Approve</button>
                                </form>
                                <form class="inline-form" method="POST" action="{{ route('admin.payments.reject', $p) }}">
                                    @csrf
                                    <input type="text" name="reason" placeholder="Reason (optional)">
                                    <button class="btn-sm danger" type="submit">Reject</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="empty">No payments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $payments->links('partials.pager') }}
@endsection