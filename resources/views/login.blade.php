@extends('layouts.app')

@section('title', 'PCByte | Log in')

@section('content')
    <div class="auth-wrap">
        <form class="panel auth-card" method="POST" action="{{ route('login') }}">
            @csrf
            <h1>PCByte</h1>
            <p class="hint">Log in to your account</p>

            @if ($errors->any())
                <div class="flash error">{{ $errors->first() }}</div>
            @endif

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <label class="check">
                <input type="checkbox" name="remember"> Remember me
            </label>

            <button class="btn" type="submit">Log in</button>

            <p class="auth-alt">No account yet? <a href="{{ route('register') }}">Register</a></p>
        </form>
    </div>
@endsection