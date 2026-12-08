@extends('layouts.admin')

@section('title', 'My jobs')

@section('content')
    <h1 class="admin-h1">My jobs</h1>
    <p class="admin-sub">Requests assigned to you.</p>
    @include('partials.flash')

    @forelse ($jobs as $j)
        <div class="panel bill-card">
            <div class="bill-top">
                <div>
                    <strong>#{{ $j->id }} {{ \Illuminate\Support\Str::headline($j->service_type) }}{{ $j->plan_name ? ' - ' . $j->plan_name : '' }}</strong>
                    <p class="bill-meta">{{ $j->user?->name }} &middot; {{ $j->address ?: 'In store' }}</p>
                    @if ($j->instructions)<p class="bill-meta">Note: {{ $j->instructions }}</p>@endif
                    @if ($j->scheduled_at)<p class="bill-meta">Scheduled {{ $j->scheduled_at->format('M d, Y g:i A') }}</p>@endif
                </div>
                <span class="badge badge-{{ $j->status }}">{{ \Illuminate\Support\Str::headline($j->status) }}</span>
            </div>

            @if (in_array($j->status, ['pending', 'in_progress']))
                <div class="pay-box">
                    <form class="inline-form" method="POST" action="{{ route('technician.jobs.status', $j) }}">
                        @csrf
                        @if ($j->status === 'pending')
                            <button class="btn-sm" name="status" value="in_progress">Start job</button>
                        @endif
                        <button class="btn-sm" name="status" value="completed">Mark completed</button>
                    </form>

                    @if ($j->service_type === 'pisowifi_harvest')
                        <form class="inline-form" method="POST" action="{{ route('technician.jobs.harvest', $j) }}" style="margin-top:8px">
                            @csrf
                            <input type="number" step="0.01" min="0" name="amount_collected" placeholder="Coins collected (PHP)" required>
                            <input type="text" name="notes" placeholder="Notes">
                            <button class="btn-sm">Record harvest</button>
                        </form>
                    @endif
                </div>
            @endif

            @if ($j->harvestRecords->count())
                <p class="bill-meta">Harvested: &#8369; {{ number_format($j->harvestRecords->sum('amount_collected'), 2) }} in {{ $j->harvestRecords->count() }} record(s).</p>
            @endif
        </div>
    @empty
        <div class="panel" style="padding:28px;text-align:center">No jobs assigned to you yet.</div>
    @endforelse
@endsection