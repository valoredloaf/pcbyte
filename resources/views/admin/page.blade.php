@extends('layouts.admin')

@section('title', $title)

@section('content')
    <div class="admin-head">
        <div>
            <h1 class="admin-h1">{{ $title }}</h1>
            <p class="admin-sub">Manage {{ strtolower($title) }}.</p>
        </div>
        <button class="btn btn-inline" type="button">Add new</button>
    </div>

    <div class="panel">
        <div class="toolbar">
            <input type="search" placeholder="Search {{ strtolower($title) }}...">
        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr><th>#</th><th>Name</th><th>Status</th><th>Date</th><th></th></tr>
                </thead>
                <tbody>
                    <tr><td colspan="5" class="empty">No records yet.</td></tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection