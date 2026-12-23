@extends('layouts.app')
@section('title', 'Activity Log')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Activity Log</h1>
        <p class="page-sub">A record of changes made to your account</p>
    </div>
    <a href="{{ route('settings.index') }}" class="btn-soft"><i class="bi bi-arrow-left"></i> Back to settings</a>
</div>

<div class="card-glass panel">
    <table class="data">
        <thead><tr><th>When</th><th>Description</th><th>Event</th><th>Subject</th></tr></thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td data-label="When">{{ $log->created_at->diffForHumans() }}</td>
                    <td data-label="Description" class="fw-bold">{{ ucfirst($log->description) }}</td>
                    <td data-label="Event"><span class="pill pill-blue">{{ ucfirst($log->event ?? '—') }}</span></td>
                    <td data-label="Subject" class="muted">{{ class_basename($log->subject_type ?? '') }} #{{ $log->subject_id ?? '' }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center muted" style="padding:40px;">No activity recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-3">{{ $logs->links() }}</div>
</div>
@endsection
