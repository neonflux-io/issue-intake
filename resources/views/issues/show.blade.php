@extends('layouts.app')

@section('title', $issue->title)

@section('content')
    <p class="meta"><a href="{{ route('issues.index') }}">&larr; Back to issues</a></p>
    <h1>{{ $issue->title }}</h1>
    <p class="meta">Issue #{{ $issue->id }}</p>

    @if ($errors->any())
        <div class="error-summary" role="alert">
            <strong>Update didn’t go through:</strong>
            <ul>
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <h2>Details</h2>
        <dl>
            <dt>Title</dt>
            <dd>{{ $issue->title }}</dd>
            <dt>Priority</dt>
            <dd><span class="badge {{ in_array($issue->priority, ['high', 'urgent'], true) ? 'high' : '' }}">{{ $issue->priority }}</span></dd>
            <dt>Category</dt>
            <dd>{{ $issue->category }}</dd>
            <dt>Status</dt>
            <dd>{{ str_replace('_', ' ', $issue->status) }}</dd>
            <dt>Due date</dt>
            <dd>{{ $issue->due_at?->format('Y-m-d H:i') ?? '—' }}</dd>
            <dt>Created</dt>
            <dd>{{ $issue->created_at?->format('Y-m-d H:i') ?? '—' }}</dd>
            <dt>Updated</dt>
            <dd>{{ $issue->updated_at?->format('Y-m-d H:i') ?? '—' }}</dd>
        </dl>
    </div>

    <div class="card">
        <h2>Description</h2>
        <p style="white-space: pre-wrap; margin: 0;">{{ $issue->description }}</p>
    </div>

    <div class="card">
        <h2>Auto-filled triage</h2>
        <p class="meta" style="margin: 0 0 0.35rem;">Summary</p>
        <p style="margin: 0 0 1rem;">{{ $issue->summary ?? '—' }}</p>
        <p class="meta" style="margin: 0 0 0.35rem;">Next action</p>
        <p style="margin: 0;">{{ $issue->suggested_next_action ?? '—' }}</p>
    </div>

    <div class="card">
        <h2>Escalation</h2>
        <p style="margin: 0 0 0.35rem;">
            @if ($issue->is_escalated)
                <span class="badge escalation">Escalated</span>
            @else
                <span class="meta">Not escalated</span>
            @endif
        </p>
        @if ($issue->is_escalated && filled($issue->escalation_reason))
            <p class="meta" style="margin: 0.5rem 0 0;">Reason</p>
            <p style="margin: 0;">{{ $issue->escalation_reason }}</p>
        @elseif (! $issue->is_escalated)
            <p class="meta" style="margin: 0.5rem 0 0;">Not flagged.</p>
        @endif
    </div>

    <div class="card">
        <h2>Status</h2>
        <p class="meta" style="margin: 0 0 0.75rem;">Quick change — use Edit for everything else.</p>
        <form method="post" action="{{ route('issues.update', $issue) }}" class="inline-form">
            @csrf
            @method('PATCH')
            <div class="field">
                <label for="quick_status">Status</label>
                <select id="quick_status" name="status" required>
                    @foreach (['open', 'in_progress', 'resolved', 'closed'] as $s)
                        <option value="{{ $s }}" @selected(old('status', $issue->status) === $s)>{{ str_replace('_', ' ', $s) }}</option>
                    @endforeach
                </select>
                @error('status')<div class="errors">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <button type="submit" class="btn btn-primary">Save status</button>
            </div>
        </form>
    </div>

    <p>
        <a href="{{ route('issues.edit', $issue) }}" class="btn btn-primary">Edit</a>
    </p>
@endsection
