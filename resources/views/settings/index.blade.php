@extends('layouts.app')
@section('title', 'Settings')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Settings</h1>
        <p class="page-sub">Configure how your dashboard looks and behaves</p>
    </div>
    <a href="{{ route('settings.activity') }}" class="btn-soft"><i class="bi bi-clock-history"></i> Activity log</a>
</div>

<div class="grid-2">
    {{-- Preferences --}}
    <div class="card-glass panel">
        <div class="panel-head"><h2 class="panel-title"><i class="bi bi-sliders"></i> Preferences</h2></div>
        <form method="POST" action="{{ route('settings.update') }}">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label">Currency</label><input type="text" name="currency" class="form-control" value="{{ $user->currency }}"></div>
            <div class="mb-3"><label class="form-label">Timezone</label>
                <select name="timezone" class="form-select">
                    @foreach(['Asia/Kolkata','Asia/Dubai','Asia/Singapore','Europe/London','America/New_York','America/Los_Angeles','Australia/Sydney','UTC'] as $tz)
                        <option value="{{ $tz }}" @selected($user->timezone === $tz)>{{ $tz }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Theme</label>
                <div class="d-flex gap-2">
                    <label class="theme-choice card-glass" style="flex:1;padding:14px;text-align:center;cursor:pointer;">
                        <input type="radio" name="theme" value="light" @checked($user->theme==='light') style="margin-bottom:8px;">
                        <div style="height:40px;background:linear-gradient(135deg,#f1f5f9,#fff);border-radius:8px;margin-bottom:6px;border:1px solid #e2e8f0;"></div>
                        <span class="fw-bold" style="font-size:.85rem;">☀️ Light</span>
                    </label>
                    <label class="theme-choice card-glass" style="flex:1;padding:14px;text-align:center;cursor:pointer;">
                        <input type="radio" name="theme" value="dark" @checked($user->theme==='dark') style="margin-bottom:8px;">
                        <div style="height:40px;background:linear-gradient(135deg,#0b1120,#1e293b);border-radius:8px;margin-bottom:6px;border:1px solid #334155;"></div>
                        <span class="fw-bold" style="font-size:.85rem;">🌙 Dark</span>
                    </label>
                </div>
            </div>
            <button class="btn-grad"><i class="bi bi-check-lg"></i> Save settings</button>
        </form>
    </div>

    {{-- Account info + danger --}}
    <div>
        <div class="card-glass panel mb-3">
            <div class="panel-head"><h2 class="panel-title"><i class="bi bi-person-badge"></i> Account</h2></div>
            <div class="d-flex align-center gap-3 mb-3">
                <img src="{{ $user->avatar_url }}" class="avatar" style="width:56px;height:56px;">
                <div><div class="fw-bold">{{ $user->name }}</div><div class="muted" style="font-size:.85rem;">{{ $user->email }}</div></div>
            </div>
            <div class="d-flex justify-between mb-2" style="font-size:.9rem;"><span class="muted">Role</span><span class="fw-bold">{{ ucfirst($user->getRoleNames()->first() ?? 'user') }}</span></div>
            <div class="d-flex justify-between mb-2" style="font-size:.9rem;"><span class="muted">Email verified</span><span>@if($user->email_verified_at)<span class="pill pill-green">Yes</span>@else<span class="pill pill-amber">No</span>@endif</span></div>
            <div class="d-flex justify-between" style="font-size:.9rem;"><span class="muted">Joined</span><span class="fw-bold">{{ $user->created_at?->format('d M Y') }}</span></div>
            <a href="{{ route('profile.edit') }}" class="btn-soft w-100 mt-3" style="justify-content:center;"><i class="bi bi-pencil"></i> Edit profile</a>
        </div>

        <div class="card-glass panel">
            <div class="panel-head"><h2 class="panel-title"><i class="bi bi-info-circle"></i> About</h2></div>
            <p class="muted" style="font-size:.9rem;margin:0;">Finance Dashboard — your personal money manager. All data is stored securely and scoped to your account only. Balances update automatically with every transaction.</p>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Live theme preview when choosing a radio.
document.querySelectorAll('input[name="theme"]').forEach(function (r) {
    r.addEventListener('change', function () {
        document.documentElement.setAttribute('data-theme', this.value);
        try { localStorage.setItem('fd-theme', this.value); } catch(e) {}
    });
});
</script>
@endpush
@endsection
