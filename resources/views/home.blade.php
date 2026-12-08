@extends('layouts.app')

@section('title', 'PCByte | Home')

@section('content')
    {{-- Hero --}}
    <section class="hero">
        <div class="hero-text">
            <p class="tagline">If you can dream it, we can make it</p>
            <h1>Stay Connected</h1>
            <p class="sub">From devices to home service and PisoWiFi billing</p>
        </div>
        <div class="hero-image">
            <img src="{{ asset('images/hero.png') }}" alt="PCByte monitor, printer, inks and PisoWiFi unit" style="display:block;width:100%;max-width:400px;height:auto;">
        </div>
    </section>

    {{-- Products carousel --}}
    <section class="container products">
        @include('partials.flash')

        <h2 class="section-title">Our Products</h2>

        <div class="carousel">
            <button class="arrow" type="button" data-dir="-1" aria-label="Previous products">&#9664;</button>

            <div class="track" id="product-track">
                @forelse ($products as $product)
                    <article class="product-card">
                        <div class="product-img"></div>
                        <h3>{{ $product->productName }}</h3>
                        <p class="price">&#8369; {{ number_format($product->sellingPrice, 2) }}</p>
                        <form class="add-cart" method="POST" action="{{ route('cart.add', $product->productID) }}">
                            @csrf
                            <button class="btn-sm" type="submit">Add to cart</button>
                        </form>
                    </article>
                @empty
                    <p>No products yet.</p>
                @endforelse
            </div>

            <button class="arrow" type="button" data-dir="1" aria-label="Next products">&#9654;</button>
        </div>
    </section>

    <script>
        document.querySelectorAll('.carousel .arrow').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var track = document.getElementById('product-track');
                track.scrollBy({ left: Number(btn.dataset.dir) * 260, behavior: 'smooth' });
            });
        });
    </script>
@endsection