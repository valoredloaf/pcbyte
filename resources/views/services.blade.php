@extends('layouts.app')

@section('title', 'PCByte | Services')

@section('content')
    <div class="container">
        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="flash" style="background:#fdecec;border-color:#f5b5b5;color:#8a1c1c;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="services-grid">
            {{-- Installation --}}
            <section>
                <h2 class="section-title">Installation</h2>
                <p class="hint">Choose subscription tier</p>

                <form method="POST" action="{{ route('services.install') }}">
                    @csrf
                    <div class="panel tiers">
                        @forelse ($plans as $plan)
                            <label class="tier">
                                <input type="radio" name="tier" value="{{ $plan->id }}" @checked(old('tier', $plans->first()->id) == $plan->id)>
                                <span class="tier-body">
                                    <strong>{{ $plan->name }}</strong>
                                    <small>Price: &#8369; {{ number_format($plan->price, 2) }}</small>
                                </span>
                            </label>
                        @empty
                            <p>No plans available yet.</p>
                        @endforelse
                    </div>
                    <div class="panel form-panel" style="margin-top:16px;">
                        <label for="install_address">Installation address</label>
                        <input id="install_address" type="text" name="install_address" value="{{ old('install_address') }}" required>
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
                            <option value="" disabled @selected(!old('service_type'))></option>
                            @foreach ($types as $value => $label)
                                <option value="{{ $value }}" @selected(old('service_type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>

                        <label for="address">Address</label>
                        <input id="address" type="text" name="address" value="{{ old('address') }}">

                        <label for="landmark">Landmark/instructions</label>
                        <textarea id="landmark" name="landmark" rows="5">{{ old('landmark') }}</textarea>
                    </div>
                    <button class="btn" type="submit">Submit Request</button>
                </form>
            </section>
        </div>
    </div>
@endsection