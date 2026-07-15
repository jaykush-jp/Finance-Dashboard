@extends('layouts.guest')
@section('title', 'Verify email')

@section('auth')
    <h1>Verify your email</h1>
    <p class="sub">We've sent a verification link to your inbox. Please click it to activate your account.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">A fresh verification link has been sent to your email.</div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn-grad w-100 mb-3" style="justify-content:center;">Resend verification email</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-soft w-100" style="justify-content:center;">Log out</button>
    </form>
@endsection
