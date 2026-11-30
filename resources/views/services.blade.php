@extends('layouts.app')

@section('title', 'PCByte | Services')

@section('content')
    <div class="container">
        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif

        <div class="services-grid">
            {{-- Installation --}}
            <section>
                <h2 class="section-title">Installation</h2>
                <p class="hint">Choose subscription tier</p>

                <form method="POST" action="{{ route('services.install') }}">
                    @csrf
                    <div class="panel tiers">
                        <label class="tier">
                            <input type="radio" name="tier" value="1" checked>
                            <span class="tier-body">
                                <strong>Tier 1 - 30 mbps</strong>
                                <small>Price: XXX</small>
                            </span>
                        </label>
                        <label class="tier">
                            <input type="radio" name="tier" value="2">
                            <span class="tier-body">
                                <strong>Tier 2 - 50 mbps</strong>
                                <small>Price: XXX</small>
                            </span>
                        </label>
                        <label class="tier">
                            <input type="radio" name="tier" value="3">
                            <span class="tier-body">
                                <strong>Tier 3 - 100 mbps</strong>
                                <small>Price: XXX</small>
                            </span>
                        </label>
                    </div>
                    <button class="btn" type="submit">Select tier</button>
                </form>
            </section>

            {{-- Repair / Harvest --}}
            <section>
                <h2 class="section-title">Repair / Harvest</h2>
                <p class="hint">Send us a request</p>

                <form method="POST" action="{{ route('services.request') }}">
                    @csrf
                    <div class="panel form-panel">
                        <label for="service_type">Service Type</label>
                        <select id="service_type" name="service_type" required>
                            <option value="" disabled selected></option>
                            <option value="repair_instore">Repair (in-store)</option>
                            <option value="repair_home">Repair (home service)</option>
                            <option value="wifi_repair">PisoWiFi repair</option>
                            <option value="wifi_harvest">PisoWiFi harvest</option>
                        </select>

                        <label for="address">Address</label>
                        <input id="address" type="text" name="address">

                        <label for="landmark">Landmark/instructions</label>
                        <textarea id="landmark" name="landmark" rows="5"></textarea>
                    </div>
                    <button class="btn" type="submit">Submit Request</button>
                </form>
            </section>
        </div>
    </div>
@endsection
