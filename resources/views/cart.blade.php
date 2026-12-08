@extends('layouts.app')

@section('title', 'PCByte | Cart')

@section('content')
    <div class="container narrow">
        @include('partials.flash')
        <h2 class="section-title" style="margin-bottom:14px">Your cart</h2>

        @if (count($lines))
            <form method="POST" action="{{ route('cart.update') }}" class="panel table-wrap">
                @csrf
                <table>
                    <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($lines as $l)
                            <tr>
                                <td>{{ $l['name'] }}</td>
                                <td>&#8369; {{ number_format($l['price'], 2) }}</td>
                                <td><input class="qty-input" type="number" min="0" max="99" name="qty[{{ $l['id'] }}]" value="{{ $l['qty'] }}"></td>
                                <td>&#8369; {{ number_format($l['sub'], 2) }}</td>
                                <td><button class="btn-sm ghost" type="submit" formaction="{{ route('cart.remove', $l['id']) }}">Remove</button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="padding:12px 0"><button class="btn-sm ghost" type="submit">Update quantities</button></div>
            </form>

            <div class="cart-total">Total: &#8369; {{ number_format($total, 2) }}</div>

            <form method="POST" action="{{ route('checkout') }}">
                @csrf
                <div class="panel form-panel">
                    <label for="fulfillment">Pickup or delivery</label>
                    <select id="fulfillment" name="fulfillment">
                        <option value="pickup" @selected(old('fulfillment') !== 'delivery')>Pickup at the store</option>
                        <option value="delivery" @selected(old('fulfillment') === 'delivery')>Delivery</option>
                    </select>
                    <label for="delivery_address">Delivery address (for delivery only)</label>
                    <input id="delivery_address" type="text" name="delivery_address" value="{{ old('delivery_address') }}">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                </div>
                <button class="btn" type="submit">Place order</button>
                <p class="small" style="text-align:center">You pay after placing the order, by cash or GCash, on the Bills page.</p>
            </form>
        @else
            <div class="panel" style="padding:28px;text-align:center">
                <p>Your cart is empty.</p>
                <a class="btn-sm" href="{{ route('home') }}">Browse products</a>
            </div>
        @endif
    </div>
@endsection