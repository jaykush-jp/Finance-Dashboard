@extends('layouts.app')
@section('title', 'Bills & Subscriptions')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Bills & Subscriptions</h1>
        <p class="page-sub">Never miss a payment — reminders run automatically</p>
    </div>
    <button class="btn-grad" data-bs-toggle="modal" data-bs-target="#billModal"><i class="bi bi-plus-lg"></i> Add {{ $type === 'subscription' ? 'Subscription' : 'Bill' }}</button>
</div>

<div class="d-flex gap-2 mb-3">
    <a href="{{ route('bills.index', ['type' => 'bill']) }}" class="btn-soft {{ $type === 'bill' ? 'active' : '' }}" style="{{ $type === 'bill' ? 'background:var(--gradient);color:#fff;border:none;' : '' }}">Bills</a>
    <a href="{{ route('bills.index', ['type' => 'subscription']) }}" class="btn-soft {{ $type === 'subscription' ? 'active' : '' }}" style="{{ $type === 'subscription' ? 'background:var(--gradient);color:#fff;border:none;' : '' }}">Subscriptions</a>
</div>

<div class="card-glass panel">
    <table class="data">
        <thead><tr><th>Name</th><th>Category</th><th>Amount</th><th>Due date</th><th>Frequency</th><th>Status</th><th></th></tr></thead>
        <tbody>
            @forelse($bills as $bill)
                <tr data-row>
                    <td data-label="Name" class="fw-bold">{{ $bill->name }}</td>
                    <td data-label="Category">{{ $bill->category ?: '—' }}</td>
                    <td data-label="Amount" class="fw-bold">{{ money($bill->amount) }}</td>
                    <td data-label="Due date">{{ $bill->due_date->format('d M Y') }}</td>
                    <td data-label="Frequency"><span class="pill pill-blue">{{ ucfirst($bill->frequency) }}</span></td>
                    <td data-label="Status">@if($bill->is_paid)<span class="pill pill-green">Paid</span>@else<span class="pill pill-amber">Pending</span>@endif</td>
                    <td class="text-end d-flex gap-2 justify-content-end">
                        @unless($bill->is_paid)
                            <form method="POST" action="{{ route('bills.paid', $bill) }}" data-ajax><button class="btn-soft" style="padding:6px 10px;color:var(--accent-green);border-color:rgba(16,185,129,.3);"><i class="bi bi-check-lg"></i></button></form>
                        @endunless
                        <button class="btn-soft" style="padding:6px 10px;color:var(--accent-red);border-color:rgba(239,68,68,.3);" data-delete-url="{{ route('bills.destroy', $bill) }}" data-delete-label="{{ $bill->name }}"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center muted" style="padding:40px;">No {{ $type }}s added.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="modal fade" id="billModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-glass" style="border:none;">
            <form method="POST" action="{{ route('bills.store') }}" data-ajax data-close-modal="billModal">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <div class="modal-header" style="border-color:var(--border);"><h5 class="modal-title fw-bold">Add {{ ucfirst($type) }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Category</label><input type="text" name="category" class="form-control" placeholder="e.g. Electricity"></div>
                        <div class="col-md-6"><label class="form-label">Amount *</label><input type="number" step="0.01" min="0.01" name="amount" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Due date *</label><input type="date" name="due_date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                        <div class="col-md-6"><label class="form-label">Frequency *</label><select name="frequency" class="form-select"><option value="monthly">Monthly</option><option value="weekly">Weekly</option><option value="quarterly">Quarterly</option><option value="yearly">Yearly</option><option value="once">Once</option></select></div>
                        <div class="col-md-6"><label class="form-label">Reminder (days before)</label><input type="number" min="0" max="60" name="reminder_days" class="form-control" value="3"></div>
                        <div class="col-md-6"><label class="form-label">Pay from</label><select name="bank_account_id" class="form-select"><option value="">None</option>@foreach($banks as $b)<option value="{{ $b->id }}">{{ $b->bank_name }}</option>@endforeach</select></div>
                        <div class="col-md-6 d-flex align-center" style="padding-top:28px;"><label class="d-flex align-center gap-2" style="cursor:pointer;"><input type="checkbox" name="auto_pay" value="1"> Auto-pay enabled</label></div>
                    </div>
                </div>
                <div class="modal-footer" style="border-color:var(--border);"><button type="button" class="btn-soft" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn-grad">Save</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
