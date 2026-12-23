@extends('layouts.app')
@section('title', 'Shared Access')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Shared Access</h1>
        <p class="page-sub">Apne dashboard ko doosre logon ke saath share karo — har koi apne email/password se login karega, par data same rahega</p>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0" style="padding-left:18px;">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="grid-2">
    {{-- Add member --}}
    <div class="card-glass panel">
        <div class="panel-head"><h2 class="panel-title"><i class="bi bi-person-plus"></i> Add a user</h2></div>
        <p class="muted" style="font-size:.9rem;margin-bottom:16px;">
            Naya user aapke saare accounts, transactions, budgets aur goals dekh aur manage kar payega —
            jaise joint/family finance. Activity log me record rahega ki kisne kya kiya.
        </p>
        <form method="POST" action="{{ route('shared-access.store') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Full name</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
            <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Confirm password</label><input type="password" name="password_confirmation" class="form-control" required></div>
            <button class="btn-grad"><i class="bi bi-person-plus"></i> Add user</button>
        </form>
    </div>

    {{-- Members list --}}
    <div class="card-glass panel">
        <div class="panel-head"><h2 class="panel-title"><i class="bi bi-people"></i> People with access</h2></div>

        <div class="d-flex align-center gap-3 mb-3" style="padding:12px;border-radius:12px;background:var(--bg-soft);">
            <img src="{{ auth()->user()->avatar_url }}" class="avatar" style="width:46px;height:46px;">
            <div style="flex:1;">
                <div class="fw-bold">{{ auth()->user()->name }} <span class="pill pill-blue" style="margin-left:6px;">Primary</span></div>
                <div class="muted" style="font-size:.85rem;">{{ auth()->user()->email }}</div>
            </div>
        </div>

        @if($members->isEmpty())
            <p class="muted" style="font-size:.9rem;text-align:center;padding:20px 0;">Abhi tak koi aur user add nahi kiya.</p>
        @else
            <table class="data">
                <thead><tr><th>Name</th><th>Email</th><th>Added</th><th></th></tr></thead>
                <tbody>
                    @foreach($members as $member)
                        <tr data-row>
                            <td data-label="Name" class="fw-bold">{{ $member->name }}</td>
                            <td data-label="Email" class="muted">{{ $member->email }}</td>
                            <td data-label="Added">{{ $member->created_at?->format('d M Y') }}</td>
                            <td class="text-end">
                                <button class="btn-soft" style="padding:6px 10px;color:var(--accent-red);border-color:rgba(239,68,68,.3);"
                                    data-delete-url="{{ route('shared-access.destroy', $member) }}"
                                    data-delete-label="{{ $member->name }}"><i class="bi bi-person-x"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
