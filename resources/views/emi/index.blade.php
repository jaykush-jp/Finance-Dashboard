@extends('layouts.app')
@section('title', 'EMIs & Loans')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">EMIs & Loans</h1>
        <p class="page-sub">Track loan repayments and remaining balances</p>
    </div>
    <button class="btn-grad" data-bs-toggle="modal" data-bs-target="#emiModal"><i class="bi bi-plus-lg"></i> Add Loan</button>
</div>

@php $totalRemaining = $emis->sum(fn($e) => $e->remaining_amount); @endphp
<div class="stat-grid">
    <div class="card-glass stat-card"><div class="stat-icon bg-grad-red"><i class="bi bi-cash-coin"></i></div><div class="stat-label">Total outstanding</div><div class="stat-value">{{ money($totalRemaining) }}</div></div>
    <div class="card-glass stat-card"><div class="stat-icon bg-grad-amber"><i class="bi bi-calendar-check"></i></div><div class="stat-label">Monthly EMI</div><div class="stat-value">{{ money($emis->where('status','active')->sum('emi_amount')) }}</div></div>
    <div class="card-glass stat-card"><div class="stat-icon bg-grad-indigo"><i class="bi bi-list-ol"></i></div><div class="stat-label">Active loans</div><div class="stat-value">{{ $emis->where('status','active')->count() }}</div></div>
</div>

<div class="stat-grid">
    @forelse($emis as $emi)
        <div class="card-glass stat-card" data-row>
            <div class="d-flex justify-between align-center mb-2">
                <div class="fw-bold" style="font-size:1.05rem;">{{ $emi->loan_name }}</div>
                <button class="btn-soft" style="padding:5px 9px;color:var(--accent-red);border-color:rgba(239,68,68,.3);" data-delete-url="{{ route('emi.destroy', $emi) }}" data-delete-label="{{ $emi->loan_name }}"><i class="bi bi-trash"></i></button>
            </div>
            <div class="muted" style="font-size:.82rem;margin-bottom:12px;">{{ $emi->paid_months }}/{{ $emi->total_months }} months · {{ $emi->interest_rate }}% p.a.</div>
            <div class="d-flex justify-between mb-2"><span class="muted" style="font-size:.85rem;">EMI</span><span class="fw-bold">{{ money($emi->emi_amount) }}/mo</span></div>
            <div class="progress-track"><div class="progress-fill" style="width: {{ $emi->progress }}%;"></div></div>
            <div class="d-flex justify-between mt-2">
                <span class="pill pill-blue">{{ $emi->progress }}% paid</span>
                <span class="muted" style="font-size:.82rem;">{{ money($emi->remaining_amount) }} left</span>
            </div>
            @if($emi->next_due_date)<div class="muted mt-2" style="font-size:.8rem;"><i class="bi bi-calendar"></i> Next due {{ $emi->next_due_date->format('d M Y') }}</div>@endif
        </div>
    @empty
        <div class="card-glass panel text-center" style="grid-column:1/-1;padding:50px;"><i class="bi bi-calculator" style="font-size:3rem;color:var(--text-muted);"></i><p class="muted mt-3">No loans tracked.</p></div>
    @endforelse
</div>

<div class="modal fade" id="emiModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-glass" style="border:none;">
            <form method="POST" action="{{ route('emi.store') }}" data-ajax data-close-modal="emiModal">
                @csrf
                <div class="modal-header" style="border-color:var(--border);"><h5 class="modal-title fw-bold">Add Loan / EMI</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label">Loan name *</label><input type="text" name="loan_name" class="form-control" required placeholder="e.g. Home Loan"></div>
                        <div class="col-md-6"><label class="form-label">Principal *</label><input type="number" step="0.01" min="1" name="principal" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Interest rate (%)</label><input type="number" step="0.01" min="0" name="interest_rate" class="form-control" value="0"></div>
                        <div class="col-md-6"><label class="form-label">EMI amount *</label><input type="number" step="0.01" min="1" name="emi_amount" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Linked account</label><select name="bank_account_id" class="form-select"><option value="">None</option>@foreach($banks as $b)<option value="{{ $b->id }}">{{ $b->bank_name }}</option>@endforeach</select></div>
                        <div class="col-md-4"><label class="form-label">Total months *</label><input type="number" min="1" name="total_months" class="form-control" required></div>
                        <div class="col-md-4"><label class="form-label">Paid months</label><input type="number" min="0" name="paid_months" class="form-control" value="0"></div>
                        <div class="col-md-4"><label class="form-label">Next due</label><input type="date" name="next_due_date" class="form-control"></div>
                    </div>
                </div>
                <div class="modal-footer" style="border-color:var(--border);"><button type="button" class="btn-soft" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn-grad">Save loan</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
