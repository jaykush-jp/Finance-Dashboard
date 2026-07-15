@extends('layouts.guest')
@section('title', 'Forgot password')

@section('auth')
    <h1>Forgot password?</h1>
    <p class="sub">No worries — we'll email you a reset link.</p>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus placeholder="you@example.com">
        </div>
        <button type="submit" class="btn-grad w-100" style="justify-content:center;">Send reset link</button>
    </form>

    <div class="divider">or</div>
    <p class="text-center muted mb-0"><a href="{{ route('login') }}" style="color:var(--brand-1);font-weight:600;">Back to sign in</a></p>
@endsection
