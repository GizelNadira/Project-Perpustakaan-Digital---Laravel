@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-4">
        <div class="form-floating">
            <input id="email" type="email"
                class="form-control @error('email') is-invalid @enderror"
                name="email" value="{{ old('email') }}" required autofocus
                placeholder="contoh@gmail.com">
            <label for="email">Email</label>
        </div>
        @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <div class="form-floating">
            <input id="password" type="password"
                class="form-control @error('password') is-invalid @enderror"
                name="password" required placeholder="••••••••">
            <label for="password">Password</label>
        </div>
        @error('password')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Ingat Saya</label>
        </div>
        @if (Route::has('password.request'))
            <a class="text-decoration-none small" href="{{ route('password.request') }}">
                Lupa Password?
            </a>
        @endif
    </div>

    <button type="submit" class="btn btn-auth">
        Login
    </button>
</form>
@endsection
