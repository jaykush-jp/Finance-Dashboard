@extends('layouts.guest')
@section('title', 'Create account')

@section('auth')
    <h1>Create your account</h1>
    <p class="sub">Start managing your money in minutes.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Full name</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required autofocus placeholder="Jane Doe">
        </div>
        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required placeholder="you@example.com">
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required placeholder="At least 8 characters">
        </div>
        <div class="mb-3">
            <label class="form-label">Confirm password</label>
            <input type="password" name="password_confirmation" class="form-control" required placeholder="Repeat password">
        </div>
        <button type="submit" class="btn-grad w-100" style="justify-content:center;">Create account <i class="bi bi-arrow-right"></i></button>
    </form>

    <div class="divider">or</div>
    <p class="text-center muted mb-0">Already registered? <a href="{{ route('login') }}" style="color:var(--brand-1);font-weight:600;">Sign in</a></p>
@endsection
