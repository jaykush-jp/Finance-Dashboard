@php $r = Route::currentRouteName(); @endphp
<aside class="sidebar">
    <div class="brand">
        <div class="brand-logo"><i class="bi bi-wallet2"></i></div>
        <div class="brand-text">{{ config('app.name') }}<small>Personal Finance</small></div>
    </div>

    <nav>
        <div class="nav-section">Overview</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ $r === 'dashboard' ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i><span>Dashboard</span></a>

        <div class="nav-section">Money</div>
        <a href="{{ route('banks.index') }}" class="nav-link {{ str_starts_with($r ?? '', 'banks') ? 'active' : '' }}"><i class="bi bi-bank"></i><span>Bank Accounts</span></a>
        <a href="{{ route('cash.index') }}" class="nav-link {{ $r === 'cash.index' ? 'active' : '' }}"><i class="bi bi-cash-stack"></i><span>Cash Wallet</span></a>
        <a href="{{ route('income.index') }}" class="nav-link {{ $r === 'income.index' ? 'active' : '' }}"><i class="bi bi-arrow-down-circle"></i><span>Income</span></a>
        <a href="{{ route('expense.index') }}" class="nav-link {{ $r === 'expense.index' ? 'active' : '' }}"><i class="bi bi-arrow-up-circle"></i><span>Expenses</span></a>
        <a href="{{ route('transfers.index') }}" class="nav-link {{ $r === 'transfers.index' ? 'active' : '' }}"><i class="bi bi-arrow-left-right"></i><span>Transfers</span></a>

        <div class="nav-section">Planning</div>
        <a href="{{ route('budgets.index') }}" class="nav-link {{ $r === 'budgets.index' ? 'active' : '' }}"><i class="bi bi-pie-chart"></i><span>Budgets</span></a>
        <a href="{{ route('goals.index') }}" class="nav-link {{ $r === 'goals.index' ? 'active' : '' }}"><i class="bi bi-flag"></i><span>Goals</span></a>
        <a href="{{ route('emi.index') }}" class="nav-link {{ $r === 'emi.index' ? 'active' : '' }}"><i class="bi bi-calculator"></i><span>EMIs / Loans</span></a>
        <a href="{{ route('bills.index') }}" class="nav-link {{ $r === 'bills.index' ? 'active' : '' }}"><i class="bi bi-receipt"></i><span>Bills & Subs</span></a>
        <a href="{{ route('investments.index') }}" class="nav-link {{ $r === 'investments.index' ? 'active' : '' }}"><i class="bi bi-graph-up-arrow"></i><span>Investments</span></a>

        <div class="nav-section">Account</div>
        <a href="{{ route('profile.edit') }}" class="nav-link {{ $r === 'profile.edit' ? 'active' : '' }}"><i class="bi bi-person"></i><span>Profile</span></a>
        @if(auth()->user()->isPrimary())
        <a href="{{ route('shared-access.index') }}" class="nav-link {{ str_starts_with($r ?? '', 'shared-access') ? 'active' : '' }}"><i class="bi bi-people"></i><span>Shared Access</span></a>
        @endif
        <a href="{{ route('settings.index') }}" class="nav-link {{ str_starts_with($r ?? '', 'settings') ? 'active' : '' }}"><i class="bi bi-gear"></i><span>Settings</span></a>
    </nav>

    <div style="margin-top:auto; padding-top:16px;">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link w-100" style="border:none;background:none;cursor:pointer;"><i class="bi bi-box-arrow-right"></i><span>Logout</span></button>
        </form>
    </div>
</aside>
