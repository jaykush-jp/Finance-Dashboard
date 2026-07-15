@extends('layouts.guest')
@section('title', 'Sign in')

@section('auth')
    <h1>Welcome back</h1>
    <p class="sub">Sign in to continue to your dashboard.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus placeholder="you@example.com">
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required placeholder="••••••••">
        </div>
        <div class="d-flex justify-between align-center mb-3">
            <label class="d-flex align-center gap-2" style="font-size:.85rem;cursor:pointer;">
                <input type="checkbox" name="remember"> Remember me
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" style="font-size:.85rem;color:var(--brand-1);">Forgot password?</a>
            @endif
        </div>
        <button type="submit" class="btn-grad w-100" style="justify-content:center;">Sign in <i class="bi bi-arrow-right"></i></button>
    </form>

    <div class="divider">or</div>
    <p class="text-center muted mb-0">Don't have an account? <a href="{{ route('register') }}" style="color:var(--brand-1);font-weight:600;">Create one</a></p>
@endsection
