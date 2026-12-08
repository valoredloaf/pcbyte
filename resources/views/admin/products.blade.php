@extends('layouts.admin')

@section('title', 'Products')

@section('content')
    <h1 class="admin-h1">Products</h1>
    <p class="admin-sub">Products come from the shop's POS database. Here you choose which ones show in the online store.</p>
    @include('partials.flash')

    <form class="toolbar" method="GET" action="{{ route('admin.products') }}">
        <input type="search" name="q" value="{{ $q }}" placeholder="Search products">
    </form>

    <div class="panel table-wrap">
        <table>
            <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($products as $p)
                    @php $listed = ! $unlisted->has($p->productID); @endphp
                    <tr>
                        <td>{{ $p->productName }}</td>
                        <td>{{ $p->category }}</td>
                        <td>&#8369; {{ number_format($p->sellingPrice, 2) }}</td>
                        <td><span class="badge {{ $listed ? 'badge-active' : 'badge-suspended' }}">{{ $listed ? 'Listed' : 'Unlisted' }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('admin.products.toggle', $p->productID) }}">
                                @csrf
                                <button class="btn-sm {{ $listed ? 'ghost' : '' }}" type="submit">{{ $listed ? 'Unlist' : 'List' }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection