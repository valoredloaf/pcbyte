@extends('layouts.app')

@section('title', 'PCByte | Register')

@section('content')
    <div class="auth-wrap">
        <form class="panel auth-card" method="POST" action="{{ route('register') }}">
            @csrf
            <h1>Create an account</h1>
            <p class="hint">Shop, book repairs, and manage your PisoWiFi</p>

            @if ($errors->any())
                <div class="flash error">{{ $errors->first() }}</div>
            @endif

            <label for="name">Full name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>

            <button class="btn" type="submit">Register</button>

            <p class="auth-alt">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
        </form>
    </div>
@endsection