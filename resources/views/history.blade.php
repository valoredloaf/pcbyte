@extends('layouts.app')

@section('title', 'PCByte | History')

@section('content')
    <div class="container narrow">
        <div class="history-head">
            <label class="select-title">
                <select aria-label="Filter history" onchange="/* filter later */">
                    <option>History</option>
                    <option>Orders</option>
                    <option>Repairs</option>
                    <option>Billings</option>
                </select>
            </label>
        </div>

        <div class="panel history-list">
            {{-- Sample rows. Replace with a @foreach over the customer's records. --}}
            <div class="history-row">
                <div>
                    <strong>Piso Wifi Repair</strong>
                    <span class="date">Date: XX/XX/XXXX</span>
                </div>
                <a href="#">View Details</a>
            </div>
            <div class="history-row">
                <div>
                    <strong>Order #0001</strong>
                    <span class="date">Date: XX/XX/XXXX</span>
                </div>
                <a href="#">View Details</a>
            </div>
            <div class="history-row">
                <div>
                    <strong>Monthly Internet Bill</strong>
                    <span class="date">Date: XX/XX/XXXX</span>
                </div>
                <a href="#">View Details</a>
            </div>
        </div>
    </div>
@endsection
