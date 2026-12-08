@extends('layouts.app')

@section('title', 'PCByte | Bills')

@section('content')
    <div class="container narrow">
        @include('partials.flash')
        <h2 class="section-title" style="margin-bottom:14px">Your bills</h2>

        @forelse ($bills as $bill)
            <section class="panel bill-card">
                <div class="bill-top">
                    <div>
                        <strong>{{ $bill->description }}</strong>
                        <p class="bill-meta">
                            {{ $bill->invoiceNumber() }} &middot; Due {{ $bill->due_date->format('M d, Y') }}
                            @if ($bill->period_start && $bill->period_end)
                                &middot; Covers {{ $bill->period_start->format('M d') }} to {{ $bill->period_end->format('M d, Y') }}
                            @endif
                        </p>
                    </div>
                    <div style="text-align:right">
                        <div class="bill-amount">&#8369; {{ number_format($bill->amount, 2) }}</div>
                        <span class="badge badge-{{ $bill->status }}">{{ \Illuminate\Support\Str::headline($bill->status) }}</span>
                    </div>
                </div>

                @php $last = $bill->payments->first(); @endphp
                @if ($bill->status === 'pending_verification')
                    <p class="bill-meta">Your GCash payment (ref {{ $last?->reference_number }}) is waiting for approval.</p>
                @elseif ($bill->status === 'paid')
                    <p class="bill-meta">Paid {{ $bill->paid_at?->format('M d, Y') }} by {{ $last?->method === 'gcash' ? 'GCash' : 'cash' }}.</p>
                @elseif (in_array($bill->status, ['unpaid', 'overdue']))
                    @if ($last && $last->status === 'rejected')
                        <p class="bill-meta" style="color:#9b1c1c">Your last GCash payment was rejected{{ $last->notes ? ': ' . $last->notes : '' }}. Please send it again.</p>
                    @endif
                    <div class="pay-box">
                        <div class="pay-cols">
                            <div>
                                <h4>Pay by cash</h4>
                                <p>Pay at the store, or give it to our technician. We will mark this bill as paid.</p>
                            </div>
                            <div>
                                <h4>Pay by GCash</h4>
                                <p>Send {{ number_format($bill->amount, 2) }} to our GCash number ({{ config('services.gcash.number', 'ask the store') }}), then enter the reference number and upload the screenshot.</p>
                                <form method="POST" action="{{ route('bills.gcash', $bill) }}" enctype="multipart/form-data" class="form-panel">
                                    @csrf
                                    <label for="ref{{ $bill->id }}">Reference number</label>
                                    <input id="ref{{ $bill->id }}" type="text" name="reference_number" maxlength="50" required>
                                    <label for="shot{{ $bill->id }}">Screenshot</label>
                                    <input id="shot{{ $bill->id }}" type="file" name="screenshot" accept="image/*" required>
                                    <button class="btn-sm" type="submit">Send payment</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            </section>
        @empty
            <div class="panel" style="padding:28px;text-align:center">You have no bills yet.</div>
        @endforelse
    </div>
@endsection