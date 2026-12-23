@extends('layouts.app')
@section('title', 'Investments')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Investments</h1>
        <p class="page-sub">Track your portfolio across all asset classes</p>
    </div>
    <button class="btn-grad" data-bs-toggle="modal" data-bs-target="#investModal"><i class="bi bi-plus-lg"></i> Add Investment</button>
</div>

@php $pl = $totals['current'] - $totals['invested']; $plPct = percent($pl, max($totals['invested'],1), 100000); @endphp
<div class="stat-grid">
    <div class="card-glass stat-card"><div class="stat-icon bg-grad-blue"><i class="bi bi-cash-stack"></i></div><div class="stat-label">Invested</div><div class="stat-value">{{ money($totals['invested']) }}</div></div>
    <div class="card-glass stat-card"><div class="stat-icon bg-grad-violet"><i class="bi bi-graph-up-arrow"></i></div><div class="stat-label">Current value</div><div class="stat-value">{{ money($totals['current']) }}</div></div>
    <div class="card-glass stat-card"><div class="stat-icon {{ $pl >= 0 ? 'bg-grad-green' : 'bg-grad-red' }}"><i class="bi {{ $pl >= 0 ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}"></i></div><div class="stat-label">Total P/L</div><div class="stat-value {{ $pl >= 0 ? 'trend-up' : 'trend-down' }}">{{ money($pl) }}</div></div>
</div>

<div class="card-glass panel">
    <table class="data">
        <thead><tr><th>Name</th><th>Type</th><th>Invested</th><th>Current</th><th>P/L</th><th>Return</th><th></th></tr></thead>
        <tbody>
            @forelse($investments as $inv)
                <tr data-row>
                    <td data-label="Name" class="fw-bold">{{ $inv->name }}</td>
                    <td data-label="Type"><span class="pill pill-blue">{{ ucwords(str_replace('_',' ',$inv->type)) }}</span></td>
                    <td data-label="Invested">{{ money($inv->invested_amount) }}</td>
                    <td data-label="Current" class="fw-bold">{{ money($inv->current_value) }}</td>
                    <td data-label="P/L" class="fw-bold {{ $inv->profit_loss >= 0 ? 'trend-up' : 'trend-down' }}">{{ money($inv->profit_loss) }}</td>
                    <td data-label="Return" class="{{ $inv->profit_loss >= 0 ? 'trend-up' : 'trend-down' }}">{{ $inv->return_percent }}%</td>
                    <td class="text-end"><button class="btn-soft" style="padding:6px 10px;color:var(--accent-red);border-color:rgba(239,68,68,.3);" data-delete-url="{{ route('investments.destroy', $inv) }}" data-delete-label="{{ $inv->name }}"><i class="bi bi-trash"></i></button></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center muted" style="padding:40px;">No investments tracked.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="modal fade" id="investModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-glass" style="border:none;">
            <form method="POST" action="{{ route('investments.store') }}" data-ajax data-close-modal="investModal">
                @csrf
                <div class="modal-header" style="border-color:var(--border);"><h5 class="modal-title fw-bold">Add Investment</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Type *</label>
                            <select name="type" class="form-select" required>
                                @foreach(['mutual_fund'=>'Mutual Fund','stock'=>'Stock','gold'=>'Gold','fd'=>'Fixed Deposit','rd'=>'Recurring Deposit','crypto'=>'Crypto','ppf'=>'PPF','nps'=>'NPS','real_estate'=>'Real Estate','other'=>'Other'] as $v=>$l)
                                    <option value="{{ $v }}">{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Invested amount *</label><input type="number" step="0.01" min="0" name="invested_amount" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Current value *</label><input type="number" step="0.01" min="0" name="current_value" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Purchased on</label><input type="date" name="purchased_on" class="form-control"></div>
                        <div class="col-12"><label class="form-label">Notes</label><input type="text" name="notes" class="form-control"></div>
                    </div>
                </div>
                <div class="modal-footer" style="border-color:var(--border);"><button type="button" class="btn-soft" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn-grad">Save</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
