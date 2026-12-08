@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
    <h1 class="admin-h1">Orders</h1>
    <p class="admin-sub">Online orders for pickup or delivery.</p>
    @include('partials.flash')

    <div class="filters">
        <a href="{{ route('admin.orders') }}" class="{{ ! $status ? 'active' : '' }}">All</a>
        @foreach (['pending', 'confirmed', 'ready', 'completed', 'cancelled'] as $s)
            <a href="{{ route('admin.orders', ['status' => $s]) }}" class="{{ $status === $s ? 'active' : '' }}">{{ ucfirst($s) }}</a>
        @endforeach
    </div>

    <div class="panel table-wrap">
        <table>
            <thead><tr><th>Order</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Fulfillment</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($orders as $o)
                    <tr>
                        <td>#{{ $o->id }}<br><span class="small">{{ $o->created_at->format('M d, g:i A') }}</span></td>
                        <td>{{ $o->user?->name }}<br><span class="small">{{ $o->user?->email }}</span></td>
                        <td>@foreach ($o->items as $i){{ $i->quantity }} x {{ $i->product_name }}<br>@endforeach</td>
                        <td>&#8369; {{ number_format($o->total, 2) }}</td>
                        <td>@php $b = $o->bills->first(); @endphp @if ($b)<span class="badge badge-{{ $b->status }}">{{ \Illuminate\Support\Str::headline($b->status) }}</span>@endif</td>
                        <td>{{ ucfirst($o->fulfillment) }}@if ($o->delivery_address)<br><span class="small">{{ $o->delivery_address }}</span>@endif @if ($o->notes)<br><span class="small">Note: {{ $o->notes }}</span>@endif</td>
                        <td>
                            <form class="inline-form" method="POST" action="{{ route('admin.orders.update', $o) }}">
                                @csrf
                                <select name="status">
                                    @foreach (['pending', 'confirmed', 'ready', 'completed', 'cancelled'] as $s)
                                        <option value="{{ $s }}" @selected($o->status === $s)>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                                <button class="btn-sm" type="submit">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links('partials.pager') }}
@endsection