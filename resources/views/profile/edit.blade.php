@extends('layouts.app')
@section('title', 'Profile')

@section('content')
{{-- Hero banner --}}
<div class="card-glass panel" style="padding:0;overflow:hidden;margin-bottom:22px;">
    <div style="height:120px;background:var(--gradient);position:relative;"></div>
    <div style="padding:0 26px 24px;margin-top:-48px;">
        <div class="d-flex align-center gap-3" style="flex-wrap:wrap;">
            <img src="{{ $user->avatar_url }}" style="width:96px;height:96px;border-radius:24px;border:4px solid var(--surface-solid);object-fit:cover;box-shadow:var(--shadow);">
            <div style="flex:1;padding-top:48px;">
                <h1 class="page-title" style="margin:0;">{{ $user->name }}</h1>
                <p class="muted" style="margin:2px 0 0;"><i class="bi bi-envelope"></i> {{ $user->email }} @if($user->phone) &nbsp;·&nbsp; <i class="bi bi-telephone"></i> {{ $user->phone }} @endif</p>
            </div>
            <div style="padding-top:48px;" class="d-flex gap-2">
                @foreach($user->getRoleNames() as $role)
                    <span class="pill pill-blue">{{ ucfirst($role) }}</span>
                @endforeach
                <span class="pill pill-green">{{ $user->currency }}</span>
            </div>
        </div>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0" style="padding-left:18px;">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

{{-- Quick stats --}}
@php
    $accountsCount = $user->bankAccounts()->count();
    $txCount = $user->transactions()->count();
    $memberSince = $user->created_at?->format('M Y');
@endphp
<div class="stat-grid">
    <div class="card-glass stat-card"><div class="stat-icon bg-grad-blue"><i class="bi bi-bank"></i></div><div class="stat-label">Accounts</div><div class="stat-value">{{ $accountsCount }}</div></div>
    <div class="card-glass stat-card"><div class="stat-icon bg-grad-violet"><i class="bi bi-receipt"></i></div><div class="stat-label">Transactions</div><div class="stat-value">{{ $txCount }}</div></div>
    <div class="card-glass stat-card"><div class="stat-icon bg-grad-teal"><i class="bi bi-calendar-heart"></i></div><div class="stat-label">Member since</div><div class="stat-value" style="font-size:1.2rem;">{{ $memberSince }}</div></div>
    <div class="card-glass stat-card"><div class="stat-icon bg-grad-amber"><i class="bi bi-clock-history"></i></div><div class="stat-label">Timezone</div><div class="stat-value" style="font-size:1rem;">{{ $user->timezone }}</div></div>
</div>

<div class="grid-2">
    <div class="card-glass panel">
        <div class="panel-head"><h2 class="panel-title"><i class="bi bi-person-gear"></i> Personal information</h2></div>
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="d-flex align-center gap-3 mb-3">
                <img src="{{ $user->avatar_url }}" class="avatar" style="width:64px;height:64px;">
                <div style="flex:1;"><label class="form-label">Change avatar</label><input type="file" name="avatar" class="form-control" accept="image/*"></div>
            </div>
            <div class="mb-3"><label class="form-label">Full name</label><input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required></div>
            <div class="mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="+91…"></div>
            <div class="row g-3 mb-3">
                <div class="col-md-4"><label class="form-label">Currency</label><input type="text" name="currency" class="form-control" value="{{ old('currency', $user->currency) }}"></div>
                <div class="col-md-4"><label class="form-label">Timezone</label><input type="text" name="timezone" class="form-control" value="{{ old('timezone', $user->timezone) }}"></div>
                <div class="col-md-4"><label class="form-label">Theme</label><select name="theme" class="form-select"><option value="light" @selected($user->theme==='light')>Light</option><option value="dark" @selected($user->theme==='dark')>Dark</option></select></div>
            </div>
            <button class="btn-grad"><i class="bi bi-check-lg"></i> Save changes</button>
        </form>
    </div>

    <div>
        <div class="card-glass panel mb-3">
            <div class="panel-head"><h2 class="panel-title"><i class="bi bi-shield-lock"></i> Change password</h2></div>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf @method('PUT')
                <div class="mb-3"><label class="form-label">Current password</label><input type="password" name="current_password" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">New password</label><input type="password" name="password" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Confirm new password</label><input type="password" name="password_confirmation" class="form-control" required></div>
                <button class="btn-grad"><i class="bi bi-key"></i> Update password</button>
            </form>
        </div>
        <div class="card-glass panel">
            <div class="panel-head"><h2 class="panel-title"><i class="bi bi-lightning-charge"></i> Quick links</h2></div>
            <div class="d-flex gap-2" style="flex-wrap:wrap;">
                <a href="{{ route('settings.index') }}" class="btn-soft"><i class="bi bi-gear"></i> Settings</a>
                <a href="{{ route('settings.activity') }}" class="btn-soft"><i class="bi bi-clock-history"></i> Activity log</a>
                <a href="{{ route('dashboard') }}" class="btn-soft"><i class="bi bi-grid"></i> Dashboard</a>
            </div>
        </div>
    </div>
</div>
@endsection
