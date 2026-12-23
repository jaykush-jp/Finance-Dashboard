@extends('layouts.app')
@section('title', 'Cash Wallet')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Cash Wallet</h1>
        <p class="page-sub">Your physical cash on hand and movement history</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn-grad" data-bs-toggle="modal" data-bs-target="#addCashModal"><i class="bi bi-plus-circle"></i> Add Cash</button>
        <button class="btn-soft" data-bs-toggle="modal" data-bs-target="#withdrawCashModal"><i class="bi bi-dash-circle"></i> Withdraw</button>
        <button class="btn-soft" data-bs-toggle="modal" data-bs-target="#cashTransferModal"><i class="bi bi-arrow-left-right"></i> Transfer</button>
    </div>
</div>

<div class="grid-2">
    <div class="card-glass stat-card" style="background:linear-gradient(135deg,#10b981,#059669);color:#fff;">
        <div class="stat-icon" style="background:rgba(255,255,255,.2);"><i class="bi bi-cash-stack"></i></div>
        <div class="stat-label" style="color:rgba(255,255,255,.85);">Cash Balance</div>
        <div class="stat-value" style="color:#fff;font-size:2.2rem;">{{ money($cash->current_balance) }}</div>
        <div style="color:rgba(255,255,255,.8);font-size:.82rem;margin-top:8px;">{{ $cash->account_holder }}</div>
    </div>
    <div class="card-glass panel">
        <div class="panel-head"><h2 class="panel-title">Quick actions</h2></div>
        <p class="muted" style="font-size:.9rem;">Use <b>Add Cash</b> when you receive physical money (salary in cash, gift, ATM withdrawal into hand). Use <b>Withdraw</b> when you spend cash. Use <b>Transfer</b> to move between cash and bank. All balances update automatically.</p>
        <div class="d-flex gap-2 mt-3">
            <button class="btn-grad" style="flex:1;justify-content:center;" data-bs-toggle="modal" data-bs-target="#addCashModal"><i class="bi bi-plus-circle"></i> Add Cash</button>
            <button class="btn-soft" style="flex:1;justify-content:center;" data-bs-toggle="modal" data-bs-target="#withdrawCashModal"><i class="bi bi-dash-circle"></i> Withdraw</button>
        </div>
    </div>
</div>

<div class="card-glass panel">
    <div class="panel-head"><h2 class="panel-title">Cash History</h2></div>
    <table class="data">
        <thead><tr><th>Date</th><th>Description</th><th>Category</th><th>Amount</th></tr></thead>
        <tbody>
            @forelse($history as $t)
                <tr>
                    <td data-label="Date">{{ $t->occurred_on->format('d M Y') }}</td>
                    <td data-label="Description" class="fw-bold">{{ $t->description ?: '—' }}</td>
                    <td data-label="Category">{{ $t->category->name ?? '—' }}</td>
                    <td data-label="Amount" class="fw-bold {{ $t->type === 'income' ? 'trend-up' : 'trend-down' }}">{{ $t->type === 'income' ? '+' : '−' }}{{ money($t->amount) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center muted" style="padding:40px;">No cash movements yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($history instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="mt-3">{{ $history->links() }}</div>
    @endif
</div>

{{-- Add Cash modal --}}
<div class="modal fade" id="addCashModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-glass" style="border:none;">
            <form method="POST" action="{{ route('cash.add') }}" data-ajax data-close-modal="addCashModal">
                @csrf
                <input type="hidden" name="direction" value="add">
                <div class="modal-header" style="border-color:var(--border);"><h5 class="modal-title fw-bold">💵 Add Cash</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Amount *</label><input type="number" step="0.01" min="0.01" name="amount" class="form-control" required autofocus></div>
                        <div class="col-md-6"><label class="form-label">Date *</label><input type="date" name="occurred_on" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                        <div class="col-12"><label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">Uncategorized</option>
                                @foreach($categories->where('type','income') as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label">Note</label><input type="text" name="description" class="form-control" placeholder="e.g. Cash gift, ATM withdrawal"></div>
                    </div>
                </div>
                <div class="modal-footer" style="border-color:var(--border);"><button type="button" class="btn-soft" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn-grad">Add Cash</button></div>
            </form>
        </div>
    </div>
</div>

{{-- Withdraw Cash modal --}}
<div class="modal fade" id="withdrawCashModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-glass" style="border:none;">
            <form method="POST" action="{{ route('cash.add') }}" data-ajax data-close-modal="withdrawCashModal">
                @csrf
                <input type="hidden" name="direction" value="withdraw">
                <div class="modal-header" style="border-color:var(--border);"><h5 class="modal-title fw-bold">💸 Withdraw / Spend Cash</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Amount *</label><input type="number" step="0.01" min="0.01" name="amount" class="form-control" required autofocus></div>
                        <div class="col-md-6"><label class="form-label">Date *</label><input type="date" name="occurred_on" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                        <div class="col-12"><label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">Uncategorized</option>
                                @foreach($categories->where('type','expense') as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label">Note</label><input type="text" name="description" class="form-control" placeholder="e.g. Groceries, auto fare"></div>
                    </div>
                </div>
                <div class="modal-footer" style="border-color:var(--border);"><button type="button" class="btn-soft" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn-grad">Withdraw</button></div>
            </form>
        </div>
    </div>
</div>

{{-- Transfer modal --}}
<div class="modal fade" id="cashTransferModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-glass" style="border:none;">
            <form method="POST" action="{{ route('transfers.store') }}" data-ajax data-close-modal="cashTransferModal">
                @csrf
                <div class="modal-header" style="border-color:var(--border);"><h5 class="modal-title fw-bold">Transfer money</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">From *</label>
                            <select name="from_account_id" class="form-select" required>
                                <option value="{{ $cash->id }}">Cash Wallet ({{ money($cash->current_balance) }})</option>
                                @foreach($banks as $b)<option value="{{ $b->id }}">{{ $b->bank_name }} ({{ money($b->current_balance) }})</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">To *</label>
                            <select name="to_account_id" class="form-select" required>
                                @foreach($banks as $b)<option value="{{ $b->id }}">{{ $b->bank_name }}</option>@endforeach
                                <option value="{{ $cash->id }}">Cash Wallet</option>
                            </select>
                        </div>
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
