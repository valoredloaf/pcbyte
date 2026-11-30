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
        {{-- Put your hero photo at public/images/hero.png --}}
        <div class="hero-image">
            @if (file_exists(public_path('images/hero.png')))
                <img src="{{ asset('images/hero.png') }}" alt="PCByte products">
            @else
                <div class="img-placeholder">Add public/images/hero.png</div>
            @endif
        </div>
    </section>

    {{-- Products carousel --}}
    <section class="container products">
        <h2 class="section-title">Our Products</h2>

        <div class="carousel">
            <button class="arrow" type="button" data-dir="-1" aria-label="Previous products">&#9664;</button>

            <div class="track" id="product-track">
                {{-- Replace these four with a @foreach over listed products later --}}
                <article class="product-card">
                    <div class="product-img"></div>
                    <h3>Product name</h3>
                    <p class="price">&#8369; 0.00</p>
                </article>
                <article class="product-card">
                    <div class="product-img"></div>
                    <h3>Product name</h3>
                    <p class="price">&#8369; 0.00</p>
                </article>
                <article class="product-card">
                    <div class="product-img"></div>
                    <h3>Product name</h3>
                    <p class="price">&#8369; 0.00</p>
                </article>
                <article class="product-card">
                    <div class="product-img"></div>
                    <h3>Product name</h3>
                    <p class="price">&#8369; 0.00</p>
                </article>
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
