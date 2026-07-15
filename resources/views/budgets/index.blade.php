@extends('layouts.app')
@section('title', 'Budgets')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Budgets</h1>
        <p class="page-sub">Set spending limits by category for {{ \Illuminate\Support\Carbon::parse($month.'-01')->format('F Y') }}</p>
    </div>
    <button class="btn-grad" data-bs-toggle="modal" data-bs-target="#budgetModal"><i class="bi bi-plus-lg"></i> Add Budget</button>
</div>

<div class="stat-grid">
    @forelse($budgets as $budget)
        @php
            $spentAmt = (float) ($spent[$budget->category_id] ?? 0);
            $pct = percent($spentAmt, (float) $budget->amount);
            $over = $spentAmt > (float) $budget->amount;
            $near = $pct >= $budget->alert_threshold;
            $barColor = $over ? '#ef4444' : ($near ? '#f59e0b' : '#10b981');
        @endphp
        <div class="card-glass stat-card" data-row>
            <div class="d-flex justify-between align-center mb-3">
                <div class="fw-bold" style="font-size:1.05rem;">{{ $budget->category->name ?? $budget->name ?? 'Budget' }}</div>
                <button class="btn-soft" style="padding:5px 9px;color:var(--accent-red);border-color:rgba(239,68,68,.3);" data-delete-url="{{ route('budgets.destroy', $budget) }}" data-delete-label="this budget"><i class="bi bi-trash"></i></button>
            </div>
            <div class="d-flex justify-between mb-2"><span class="muted" style="font-size:.85rem;">Spent</span><span class="fw-bold">{{ money($spentAmt) }} / {{ money($budget->amount) }}</span></div>
            <div class="progress-track"><div class="progress-fill" style="width: {{ min($pct,100) }}%; background: {{ $barColor }};"></div></div>
            <div class="d-flex justify-between mt-2">
                <span class="pill {{ $over ? 'pill-red' : ($near ? 'pill-amber' : 'pill-green') }}">{{ $pct }}% used</span>
                <span class="muted" style="font-size:.82rem;">{{ money(max($budget->amount - $spentAmt, 0)) }} left</span>
            </div>
        </div>
    @empty
        <div class="card-glass panel text-center" style="grid-column:1/-1;padding:50px;">
            <i class="bi bi-pie-chart" style="font-size:3rem;color:var(--text-muted);"></i>
            <p class="muted mt-3">No budgets set for this month.</p>
        </div>
    @endforelse
</div>

<div class="modal fade" id="budgetModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-glass" style="border:none;">
            <form method="POST" action="{{ route('budgets.store') }}" data-ajax data-close-modal="budgetModal">
                @csrf
                <div class="modal-header" style="border-color:var(--border);"><h5 class="modal-title fw-bold">Add Budget</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label">Category *</label><select name="category_id" class="form-select" required>@foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach</select></div>
                        <div class="col-md-6"><label class="form-label">Amount *</label><input type="number" step="0.01" min="1" name="amount" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Period *</label><select name="period" class="form-select"><option value="monthly">Monthly</option><option value="weekly">Weekly</option><option value="yearly">Yearly</option></select></div>
                        <div class="col-12"><label class="form-label">Alert threshold (%)</label><input type="number" min="1" max="100" name="alert_threshold" class="form-control" value="80"></div>
                    </div>
                </div>
                <div class="modal-footer" style="border-color:var(--border);"><button type="button" class="btn-soft" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn-grad">Save budget</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
