{{-- Shared transaction listing. Expects: $transactions, $banks, $categories, $type, $filters --}}
@php
    $pageType = $type ?? null;
    $heading = $pageType === 'income' ? 'Income' : ($pageType === 'expense' ? 'Expenses' : 'All Transactions');
    $formType = $pageType ?: 'expense';
    $exportQuery = array_filter($filters ?? []);
@endphp

<div class="page-head">
    <div>
        <h1 class="page-title">{{ $heading }}</h1>
        <p class="page-sub">Track and manage your {{ strtolower($heading) }} — balances update automatically</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('export.excel', $exportQuery) }}" class="btn-soft"><i class="bi bi-file-earmark-excel"></i> Excel</a>
        <a href="{{ route('export.pdf', $exportQuery) }}" class="btn-soft"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        <button class="btn-grad" data-bs-toggle="modal" data-bs-target="#txModal" onclick="resetTxForm()"><i class="bi bi-plus-lg"></i> Add {{ $pageType === 'income' ? 'Income' : ($pageType === 'expense' ? 'Expense' : 'Transaction') }}</button>
    </div>
</div>

{{-- Filters --}}
<div class="card-glass panel mb-3">
    <form method="GET" class="row g-2 align-items-end">
        @if($pageType)<input type="hidden" name="type" value="{{ $pageType }}">@endif
        <div class="col-md-2">
            <label class="form-label">Month</label>
            <input type="month" name="month" value="{{ $filters['month'] ?? '' }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label">Search</label>
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Description…">
        </div>
        <div class="col-md-2">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select">
                <option value="">All</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(($filters['category_id'] ?? '') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Account</label>
            <select name="bank_account_id" class="form-select">
                <option value="">All</option>
                @foreach($banks as $b)
                    <option value="{{ $b->id }}" @selected(($filters['bank_account_id'] ?? '') == $b->id)>{{ $b->bank_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1"><label class="form-label">From</label><input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="form-control"></div>
        <div class="col-md-1"><label class="form-label">To</label><input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="form-control"></div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn-grad w-100" style="justify-content:center;"><i class="bi bi-funnel"></i> Filter</button>
            <a href="{{ url()->current() }}{{ $pageType ? '?type='.$pageType : '' }}" class="btn-soft" style="justify-content:center;" title="Clear filters"><i class="bi bi-x-lg"></i></a>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="card-glass panel">
    <table class="data">
        <thead>
            <tr><th>Date</th><th>Description</th><th>Category</th><th>Account</th>@if(!$pageType)<th>Type</th>@endif<th>Amount</th><th></th></tr>
        </thead>
        <tbody>
            @forelse($transactions as $t)
                <tr data-row>
                    <td data-label="Date">{{ $t->occurred_on->format('d M Y') }}</td>
                    <td data-label="Description" class="fw-bold">{{ $t->description ?: '—' }}</td>
                    <td data-label="Category">@if($t->category)<span class="pill" style="background:{{ $t->category->color }}22;color:{{ $t->category->color }};">{{ $t->category->name }}</span>@else <span class="muted">—</span> @endif</td>
                    <td data-label="Account">{{ $t->bankAccount->bank_name ?? '—' }}</td>
                    @if(!$pageType)<td data-label="Type"><span class="pill {{ $t->type === 'income' ? 'pill-green' : 'pill-red' }}">{{ ucfirst($t->type) }}</span></td>@endif
                    <td data-label="Amount" class="fw-bold {{ $t->type === 'income' ? 'trend-up' : 'trend-down' }}">{{ $t->type === 'income' ? '+' : '−' }}{{ money($t->amount) }}</td>
                    <td class="text-end" style="white-space:nowrap;">
                        @php
                            $editData = [
                                'id' => $t->id,
                                'type' => $t->type,
                                'amount' => $t->amount,
                                'bank_account_id' => $t->bank_account_id,
                                'category_id' => $t->category_id,
                                'occurred_on' => $t->occurred_on->format('Y-m-d'),
                                'description' => $t->description,
                                'priority' => $t->priority,
                            ];
                        @endphp
                        <button class="btn-soft" style="padding:6px 10px;" title="Edit"
                            data-edit-tx="{{ json_encode($editData) }}"><i class="bi bi-pencil"></i></button>
                        <button class="btn-soft" style="padding:6px 10px;color:var(--accent-red);border-color:rgba(239,68,68,.3);"
                            data-delete-url="{{ route('transactions.destroy', $t) }}" data-delete-label="this transaction"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center muted" style="padding:40px;">No transactions found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-3">{{ $transactions->links() }}</div>
</div>

{{-- Add/Edit modal --}}
<div class="modal fade" id="txModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-glass" style="border:none;">
            <form id="txForm" method="POST" action="{{ route('transactions.store') }}" data-ajax data-close-modal="txModal" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" value="POST" id="txMethod">
                <div class="modal-header" style="border-color:var(--border);">
                    <h5 class="modal-title fw-bold" id="txModalTitle">Add Transaction</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Type *</label>
                            <select name="type" class="form-select" required id="txType">
                                <option value="expense" @selected($formType==='expense')>Expense</option>
                                <option value="income" @selected($formType==='income')>Income</option>
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Amount *</label><input type="number" step="0.01" min="0.01" name="amount" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Account *</label>
                            <select name="bank_account_id" class="form-select" required>
                                @foreach($banks as $b)<option value="{{ $b->id }}">{{ $b->bank_name }} ({{ money($b->current_balance) }})</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">Uncategorized</option>
                                @foreach($categories as $cat)<option value="{{ $cat->id }}" data-type="{{ $cat->type }}">{{ $cat->name }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Date *</label><input type="date" name="occurred_on" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                        <div class="col-md-6"><label class="form-label">Priority</label>
                            <select name="priority" class="form-select"><option value="normal">Normal</option><option value="high">High</option><option value="low">Low</option></select>
                        </div>
                        <div class="col-12"><label class="form-label">Description</label><input type="text" name="description" class="form-control" placeholder="Optional note"></div>
                        <div class="col-md-6"><label class="form-label">Attachment</label><input type="file" name="attachment" class="form-control" accept="image/*,application/pdf"></div>
                        <div class="col-md-6 d-flex align-center gap-3" style="padding-top:28px;">
                            <label class="d-flex align-center gap-2" style="cursor:pointer;"><input type="checkbox" name="is_important" value="1"> Important</label>
                            <label class="d-flex align-center gap-2" style="cursor:pointer;"><input type="checkbox" name="is_recurring" value="1"> Recurring</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-color:var(--border);">
                    <button type="button" class="btn-soft" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-grad">Save transaction</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function resetTxForm() {
    const form = document.getElementById('txForm');
    if (!form) return;
    form.reset();
    form.action = '{{ route('transactions.store') }}';
    document.getElementById('txMethod').value = 'POST';
    document.getElementById('txModalTitle').textContent = 'Add Transaction';
    form.occurred_on.value = '{{ date('Y-m-d') }}';
    form.type.value = '{{ $formType }}';
}

document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-edit-tx]');
    if (!btn) return;
    const tx = JSON.parse(btn.getAttribute('data-edit-tx'));
    const form = document.getElementById('txForm');
    form.action = '{{ url('transactions') }}/' + tx.id;
    document.getElementById('txMethod').value = 'PUT';
    document.getElementById('txModalTitle').textContent = 'Edit Transaction';
    form.type.value = tx.type;
    form.amount.value = tx.amount;
    form.bank_account_id.value = tx.bank_account_id;
    form.category_id.value = tx.category_id || '';
    form.occurred_on.value = tx.occurred_on;
    form.description.value = tx.description || '';
    if (form.priority) form.priority.value = tx.priority || 'normal';
    new bootstrap.Modal(document.getElementById('txModal')).show();
});

document.getElementById('txModal')?.addEventListener('hidden.bs.modal', resetTxForm);
</script>
@endpush
