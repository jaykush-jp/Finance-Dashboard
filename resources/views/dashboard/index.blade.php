@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Welcome back, {{ explode(' ', auth()->user()->name)[0] }} 👋</h1>
        <p class="page-sub">Here's your financial overview for {{ now()->format('F Y') }}</p>
    </div>
    <a href="{{ route('expense.index') }}" class="btn-grad"><i class="bi bi-plus-lg"></i> Add Transaction</a>
</div>

{{-- Stat cards --}}
<div class="stat-grid">
    @php
        $statCards = [
            ['label'=>'Total Balance','value'=>$cards['total_balance'],'icon'=>'bi-wallet2','grad'=>'bg-grad-indigo'],
            ['label'=>'Bank Balance','value'=>$cards['bank_balance'],'icon'=>'bi-bank','grad'=>'bg-grad-blue'],
            ['label'=>'Cash in Hand','value'=>$cards['cash_balance'],'icon'=>'bi-cash','grad'=>'bg-grad-green'],
            ['label'=>'Income (This Month)','value'=>$cards['monthly_income'],'icon'=>'bi-arrow-down-circle','grad'=>'bg-grad-teal'],
            ['label'=>'Expense (This Month)','value'=>$cards['monthly_expense'],'icon'=>'bi-arrow-up-circle','grad'=>'bg-grad-red'],
            ['label'=>'Savings (This Month)','value'=>$cards['savings'],'icon'=>'bi-piggy-bank','grad'=>'bg-grad-violet'],
            ['label'=>'Investments','value'=>$cards['investments'],'icon'=>'bi-graph-up-arrow','grad'=>'bg-grad-pink'],
            ['label'=>'Pending Bills','value'=>$cards['pending_bills'],'icon'=>'bi-receipt','grad'=>'bg-grad-amber'],
            ['label'=>'Upcoming EMI','value'=>$cards['upcoming_emi'],'icon'=>'bi-calculator','grad'=>'bg-grad-indigo'],
            ['label'=>"Today's Expense",'value'=>$cards['today_expense'],'icon'=>'bi-calendar-day','grad'=>'bg-grad-red'],
            ['label'=>'This Week Expense','value'=>$cards['week_expense'],'icon'=>'bi-calendar-week','grad'=>'bg-grad-amber'],
            ['label'=>'Credit Card Due','value'=>$cards['credit_card_due'],'icon'=>'bi-credit-card','grad'=>'bg-grad-pink'],
        ];
    @endphp

    @foreach($statCards as $c)
        <div class="card-glass stat-card">
            <div class="stat-icon {{ $c['grad'] }}"><i class="bi {{ $c['icon'] }}"></i></div>
            <div class="stat-label">{{ $c['label'] }}</div>
            <div class="stat-value">{{ money($c['value']) }}</div>
        </div>
    @endforeach
</div>

{{-- Charts row 1 --}}
<div class="grid-2">
    <div class="card-glass panel">
        <div class="panel-head"><h2 class="panel-title">Income vs Expense</h2><span class="pill pill-blue">Last 12 months</span></div>
        <div style="height:300px;"><canvas id="chart-income-expense" data-charts-url="{{ route('dashboard.charts') }}"></canvas></div>
    </div>
    <div class="card-glass panel">
        <div class="panel-head"><h2 class="panel-title">Spending by Category</h2></div>
        <div style="height:300px;"><canvas id="chart-category"></canvas></div>
    </div>
</div>

{{-- Charts row 2 --}}
<div class="grid-2">
    <div class="card-glass panel">
        <div class="panel-head"><h2 class="panel-title">Savings Trend</h2></div>
        <div style="height:260px;"><canvas id="chart-savings"></canvas></div>
    </div>
    <div class="card-glass panel">
        <div class="panel-head"><h2 class="panel-title">Balance by Account</h2></div>
        <div style="height:260px;"><canvas id="chart-bank"></canvas></div>
    </div>
</div>

{{-- Lists row --}}
<div class="grid-3">
    {{-- Latest transactions --}}
    <div class="card-glass panel" style="grid-column: span 1;">
        <div class="panel-head"><h2 class="panel-title">Recent Activity</h2><a href="{{ route('transactions.index') }}" class="muted" style="font-size:.82rem;">View all</a></div>
        @forelse($latest as $t)
            <div class="tx-row">
                <div class="tx-ico {{ $t->type === 'income' ? 'bg-grad-green' : 'bg-grad-red' }}">
                    <i class="bi {{ $t->type === 'income' ? 'bi-arrow-down' : 'bi-arrow-up' }}"></i>
                </div>
                <div class="tx-meta">
                    <div class="tx-title">{{ $t->description ?: ($t->category->name ?? 'Transaction') }}</div>
                    <div class="tx-sub">{{ $t->bankAccount->bank_name ?? '' }} · {{ $t->occurred_on->format('d M') }}</div>
                </div>
                <div class="tx-amt {{ $t->type === 'income' ? 'trend-up' : 'trend-down' }}">
                    {{ $t->type === 'income' ? '+' : '−' }}{{ money($t->amount) }}
                </div>
            </div>
        @empty
            <p class="muted text-center mt-3">No transactions yet.</p>
        @endforelse
    </div>

    {{-- Upcoming payments --}}
    <div class="card-glass panel">
        <div class="panel-head"><h2 class="panel-title">Upcoming Payments</h2><a href="{{ route('bills.index') }}" class="muted" style="font-size:.82rem;">Bills</a></div>
        @forelse($upcoming as $b)
            <div class="tx-row">
                <div class="tx-ico bg-grad-amber"><i class="bi bi-receipt"></i></div>
                <div class="tx-meta">
                    <div class="tx-title">{{ $b->name }}</div>
                    <div class="tx-sub">Due {{ $b->due_date->format('d M') }}</div>
                </div>
                <div class="tx-amt">{{ money($b->amount) }}</div>
            </div>
        @empty
            <p class="muted text-center mt-3">Nothing due soon 🎉</p>
        @endforelse
    </div>

    {{-- Health + goals --}}
    <div class="card-glass panel">
        <div class="panel-head"><h2 class="panel-title">Financial Health</h2></div>
        @php $score = $health['score']; $ringColor = $score >= 70 ? '#10b981' : ($score >= 40 ? '#f59e0b' : '#ef4444'); $dash = 2 * 3.14159 * 60; $offset = $dash - ($dash * $score / 100); @endphp
        <div class="health-ring">
            <svg width="150" height="150">
                <circle cx="75" cy="75" r="60" fill="none" stroke="var(--bg-soft)" stroke-width="12"></circle>
                <circle cx="75" cy="75" r="60" fill="none" stroke="{{ $ringColor }}" stroke-width="12" stroke-linecap="round" stroke-dasharray="{{ $dash }}" stroke-dashoffset="{{ $offset }}"></circle>
            </svg>
            <div class="val" style="color:{{ $ringColor }}">{{ $score }}</div>
        </div>
        <div class="mt-3" style="font-size:.85rem;">
            <div class="d-flex justify-between mb-2"><span class="muted">Savings rate</span><span class="fw-bold">{{ $health['savings_rate'] }}%</span></div>
            <div class="d-flex justify-between mb-2"><span class="muted">Expense ratio</span><span class="fw-bold">{{ $health['expense_ratio'] }}%</span></div>
            <div class="d-flex justify-between"><span class="muted">Emergency fund</span><span class="fw-bold">{{ $health['emergency_months'] }} mo</span></div>
        </div>
    </div>
</div>

{{-- Goals progress --}}
@if($goals->count())
<div class="card-glass panel">
    <div class="panel-head"><h2 class="panel-title">Goal Progress</h2><a href="{{ route('goals.index') }}" class="muted" style="font-size:.82rem;">Manage goals</a></div>
    <div class="grid-3" style="margin-bottom:0;">
        @foreach($goals as $g)
            <div>
                <div class="d-flex justify-between mb-2"><span class="fw-bold">{{ $g->title }}</span><span class="muted">{{ $g->progress }}%</span></div>
                <div class="progress-track"><div class="progress-fill" style="width: {{ $g->progress }}%; background: {{ $g->color }};"></div></div>
                <div class="muted mt-2" style="font-size:.8rem;">{{ money($g->saved_amount) }} of {{ money($g->target_amount) }}</div>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection
