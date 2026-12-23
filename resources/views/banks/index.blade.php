@extends('layouts.app')
@section('title', 'Bank Accounts')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Bank Accounts</h1>
        <p class="page-sub">Manage your bank accounts and track live balances</p>
    </div>
    <button class="btn-grad" data-bs-toggle="modal" data-bs-target="#bankModal"><i class="bi bi-plus-lg"></i> Add Account</button>
</div>

@php $totalBalance = $banks->sum('current_balance'); @endphp
<div class="stat-grid">
    <div class="card-glass stat-card">
        <div class="stat-icon bg-grad-indigo"><i class="bi bi-bank"></i></div>
        <div class="stat-label">Total across banks</div>
        <div class="stat-value">{{ money($totalBalance) }}</div>
    </div>
    <div class="card-glass stat-card">
        <div class="stat-icon bg-grad-blue"><i class="bi bi-list-ol"></i></div>
        <div class="stat-label">Accounts</div>
        <div class="stat-value">{{ $banks->count() }}</div>
    </div>
</div>

<div class="stat-grid">
    @forelse($banks as $bank)
        <div class="card-glass stat-card" data-row>
            <div class="d-flex justify-between align-center mb-3">
                <div class="stat-icon" style="margin-bottom:0;background:{{ $bank->color }};overflow:hidden;">
                    @if($bank->logo_url)
                        <img src="{{ $bank->logo_url }}" alt="{{ $bank->bank_name }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <i class="bi bi-bank2"></i>
                    @endif
                </div>
                <div class="d-flex gap-2">
                    <span class="pill {{ $bank->status ? 'pill-green' : 'pill-red' }}">{{ $bank->status ? 'Active' : 'Inactive' }}</span>
                </div>
            </div>
            <div class="fw-bold" style="font-size:1.1rem;">{{ $bank->bank_name }}</div>
            <div class="muted" style="font-size:.82rem;margin-bottom:10px;">{{ $bank->type_label }} · {{ $bank->masked_number ?: 'No number' }}</div>
            <div class="stat-value" style="font-size:1.4rem;">{{ money($bank->current_balance) }}</div>
            <div class="muted" style="font-size:.78rem;">Opening: {{ money($bank->opening_balance) }}</div>
            <div class="d-flex gap-2 mt-3">
                <button class="btn-soft" style="flex:1;justify-content:center;font-size:.82rem;"
                    data-edit-bank='@json($bank)'><i class="bi bi-pencil"></i> Edit</button>
                <button class="btn-soft" style="justify-content:center;color:var(--accent-red);border-color:rgba(239,68,68,.3);"
                    data-delete-url="{{ route('banks.destroy', $bank) }}" data-delete-label="{{ $bank->bank_name }}"><i class="bi bi-trash"></i></button>
            </div>
        </div>
    @empty
        <div class="card-glass panel text-center" style="grid-column:1/-1;padding:50px;">
            <i class="bi bi-bank" style="font-size:3rem;color:var(--text-muted);"></i>
            <p class="muted mt-3 mb-3">No bank accounts yet. Add your first one to get started.</p>
            <button class="btn-grad" data-bs-toggle="modal" data-bs-target="#bankModal" style="margin:0 auto;"><i class="bi bi-plus-lg"></i> Add Account</button>
        </div>
    @endforelse
</div>

{{-- Modal --}}
<div class="modal fade" id="bankModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-glass" style="border:none;">
            <form id="bankForm" method="POST" action="{{ route('banks.store') }}" data-ajax data-close-modal="bankModal" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" value="POST" id="bankMethod">
                <div class="modal-header" style="border-color:var(--border);">
                    <h5 class="modal-title fw-bold" id="bankModalTitle">Add Bank Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Bank name *</label><input type="text" name="bank_name" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Account type *</label>
                            <select name="account_type" class="form-select" required>
                                @foreach(\App\Models\BankAccount::TYPES as $val => $label)
                                    <option value="{{ $val }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Account holder</label><input type="text" name="account_holder" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Account number</label><input type="text" name="account_number" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">IFSC</label><input type="text" name="ifsc" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Branch</label><input type="text" name="branch" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">UPI ID</label><input type="text" name="upi_id" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Opening balance *</label><input type="number" step="0.01" name="opening_balance" class="form-control" value="0" required></div>
                        <div class="col-md-6"><label class="form-label">Colour</label><input type="color" name="color" class="form-control" value="#6366f1" style="height:44px;"></div>
                        <div class="col-md-6"><label class="form-label">Logo</label><input type="file" name="logo" class="form-control" accept="image/*"></div>
                        <div class="col-12"><label class="d-flex align-center gap-2" style="cursor:pointer;"><input type="checkbox" name="status" value="1" checked> Active</label></div>
                    </div>
                </div>
                <div class="modal-footer" style="border-color:var(--border);">
                    <button type="button" class="btn-soft" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-grad">Save account</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-edit-bank]');
    if (!btn) return;
    const bank = JSON.parse(btn.getAttribute('data-edit-bank'));
    const form = document.getElementById('bankForm');
    form.action = '{{ url('banks') }}/' + bank.id;
    document.getElementById('bankMethod').value = 'PUT';
    document.getElementById('bankModalTitle').textContent = 'Edit Bank Account';
    form.bank_name.value = bank.bank_name || '';
    form.account_type.value = bank.account_type || 'savings';
    form.account_holder.value = bank.account_holder || '';
    form.account_number.value = bank.account_number || '';
    form.ifsc.value = bank.ifsc || '';
    form.branch.value = bank.branch || '';
    form.upi_id.value = bank.upi_id || '';
    form.opening_balance.value = bank.opening_balance || 0;
    form.color.value = bank.color || '#6366f1';
    form.status.checked = !!bank.status;
    new bootstrap.Modal(document.getElementById('bankModal')).show();
});
document.getElementById('bankModal').addEventListener('hidden.bs.modal', function () {
    const form = document.getElementById('bankForm');
    form.reset();
    form.action = '{{ route('banks.store') }}';
    document.getElementById('bankMethod').value = 'POST';
    document.getElementById('bankModalTitle').textContent = 'Add Bank Account';
});
</script>
@endpush
