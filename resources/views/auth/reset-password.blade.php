@extends('layouts.guest')
@section('title', 'Reset password')

@section('auth')
    <h1>Reset password</h1>
    <p class="sub">Choose a new password for your account.</p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" value="{{ old('email', $request->email) }}" class="form-control" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">New password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Confirm password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button type="submit" class="btn-grad w-100" style="justify-content:center;">Reset password</button>
    </form>
@endsection
