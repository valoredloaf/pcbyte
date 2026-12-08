@extends('layouts.admin')

@section('title', 'Technicians')

@section('content')
    <h1 class="admin-h1">Technicians</h1>
    <p class="admin-sub">Technicians can be assigned to repairs, installations and harvests.</p>
    @include('partials.flash')

    <form class="inline-form" method="POST" action="{{ route('admin.technicians.store') }}" style="margin-bottom:16px">
        @csrf
        <input type="email" name="email" placeholder="Registered account email" value="{{ old('email') }}" required>
        <button class="btn-sm" type="submit">Make technician</button>
    </form>

    <div class="panel table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Open jobs</th><th>Completed</th><th></th></tr></thead>
            <tbody>
                @forelse ($technicians as $t)
                    <tr>
                        <td>{{ $t->name }}</td>
                        <td>{{ $t->email }}</td>
                        <td>{{ $t->open_jobs }}</td>
                        <td>{{ $t->done_jobs }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.technicians.remove', $t) }}" onsubmit="return confirm('Remove technician access?')">
                                @csrf
                                <button class="btn-sm ghost" type="submit">Remove</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">No technicians yet. The person must register first, then add their email above.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection