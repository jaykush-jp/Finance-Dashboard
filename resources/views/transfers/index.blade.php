@extends('layouts.app')
@section('title', 'Transfers')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Transfers</h1>
        <p class="page-sub">Move money between your accounts — both balances update instantly</p>
    </div>
    <button class="btn-grad" data-bs-toggle="modal" data-bs-target="#transferModal"><i class="bi bi-plus-lg"></i> New Transfer</button>
</div>

<div class="card-glass panel">
    <table class="data">
        <thead><tr><th>Date</th><th>From</th><th>To</th><th>Amount</th><th>Fee</th><th>Note</th><th></th></tr></thead>
        <tbody>
            @forelse($transfers as $t)
                <tr data-row>
                    <td data-label="Date">{{ $t->occurred_on->format('d M Y') }}</td>
                    <td data-label="From" class="fw-bold">{{ $t->fromAccount->bank_name ?? '—' }}</td>
                    <td data-label="To" class="fw-bold">{{ $t->toAccount->bank_name ?? '—' }}</td>
                    <td data-label="Amount" class="fw-bold">{{ money($t->amount) }}</td>
                    <td data-label="Fee">{{ money($t->fee) }}</td>
                    <td data-label="Note" class="muted">{{ $t->description ?: '—' }}</td>
                    <td class="text-end"><button class="btn-soft" style="padding:6px 10px;color:var(--accent-red);border-color:rgba(239,68,68,.3);" data-delete-url="{{ route('transfers.destroy', $t) }}" data-delete-label="this transfer"><i class="bi bi-trash"></i></button></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center muted" style="padding:40px;">No transfers yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-3">{{ $transfers->links() }}</div>
</div>

<div class="modal fade" id="transferModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-glass" style="border:none;">
            <form method="POST" action="{{ route('transfers.store') }}" data-ajax data-close-modal="transferModal">
                @csrf
                <div class="modal-header" style="border-color:var(--border);"><h5 class="modal-title fw-bold">New Transfer</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">From *</label><select name="from_account_id" class="form-select" required>@foreach($banks as $b)<option value="{{ $b->id }}">{{ $b->bank_name }} ({{ money($b->current_balance) }})</option>@endforeach</select></div>
                        <div class="col-md-6"><label class="form-label">To *</label><select name="to_account_id" class="form-select" required>@foreach($banks as $b)<option value="{{ $b->id }}">{{ $b->bank_name }}</option>@endforeach</select></div>
                        <div class="col-md-6"><label class="form-label">Amount *</label><input type="number" step="0.01" min="0.01" name="amount" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Fee</label><input type="number" step="0.01" min="0" name="fee" class="form-control" value="0"></div>
                        <div class="col-12"><label class="form-label">Date *</label><input type="date" name="occurred_on" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                        <div class="col-12"><label class="form-label">Note</label><input type="text" name="description" class="form-control"></div>
                    </div>
                </div>
                <div class="modal-footer" style="border-color:var(--border);"><button type="button" class="btn-soft" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn-grad">Transfer</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
