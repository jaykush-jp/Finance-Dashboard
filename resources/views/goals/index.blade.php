@extends('layouts.app')
@section('title', 'Goals')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Savings Goals</h1>
        <p class="page-sub">Set targets and watch your progress grow</p>
    </div>
    <button class="btn-grad" data-bs-toggle="modal" data-bs-target="#goalModal"><i class="bi bi-plus-lg"></i> Add Goal</button>
</div>

<div class="stat-grid">
    @forelse($goals as $goal)
        <div class="card-glass stat-card" data-row>
            <div class="d-flex justify-between align-center mb-3">
                <div class="stat-icon" style="margin-bottom:0;background:{{ $goal->color }};"><i class="bi {{ $goal->icon ?: 'bi-flag' }}"></i></div>
                @if($goal->is_completed)<span class="pill pill-green">Completed 🎉</span>@endif
            </div>
            <div class="fw-bold" style="font-size:1.1rem;">{{ $goal->title }}</div>
            <div class="muted" style="font-size:.82rem;margin-bottom:12px;">{{ $goal->deadline ? 'By '.$goal->deadline->format('d M Y') : 'No deadline' }}</div>
            <div class="d-flex justify-between mb-2"><span class="fw-bold">{{ money($goal->saved_amount) }}</span><span class="muted">of {{ money($goal->target_amount) }}</span></div>
            <div class="progress-track"><div class="progress-fill" style="width: {{ $goal->progress }}%; background: {{ $goal->color }};"></div></div>
            <div class="d-flex gap-2 mt-3">
                <form method="POST" action="{{ route('goals.update', $goal) }}" data-ajax style="flex:1;display:flex;gap:6px;">
                    @csrf @method('PUT')
                    <input type="number" step="0.01" name="saved_amount" class="form-control" style="padding:7px 10px;" value="{{ $goal->saved_amount }}">
                    <button class="btn-grad" style="padding:7px 12px;"><i class="bi bi-check-lg"></i></button>
                </form>
                <button class="btn-soft" style="padding:7px 11px;color:var(--accent-red);border-color:rgba(239,68,68,.3);" data-delete-url="{{ route('goals.destroy', $goal) }}" data-delete-label="{{ $goal->title }}"><i class="bi bi-trash"></i></button>
            </div>
        </div>
    @empty
        <div class="card-glass panel text-center" style="grid-column:1/-1;padding:50px;">
            <i class="bi bi-flag" style="font-size:3rem;color:var(--text-muted);"></i>
            <p class="muted mt-3">No goals yet — dream big and set your first one!</p>
        </div>
    @endforelse
</div>

<div class="modal fade" id="goalModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-glass" style="border:none;">
            <form method="POST" action="{{ route('goals.store') }}" data-ajax data-close-modal="goalModal">
                @csrf
                <div class="modal-header" style="border-color:var(--border);"><h5 class="modal-title fw-bold">Add Goal</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label">Title *</label><input type="text" name="title" class="form-control" required placeholder="e.g. Emergency fund"></div>
                        <div class="col-md-6"><label class="form-label">Target amount *</label><input type="number" step="0.01" min="1" name="target_amount" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Already saved</label><input type="number" step="0.01" min="0" name="saved_amount" class="form-control" value="0"></div>
                        <div class="col-md-6"><label class="form-label">Deadline</label><input type="date" name="deadline" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Colour</label><input type="color" name="color" class="form-control" value="#10b981" style="height:44px;"></div>
                    </div>
                </div>
                <div class="modal-footer" style="border-color:var(--border);"><button type="button" class="btn-soft" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn-grad">Save goal</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
