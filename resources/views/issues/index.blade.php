@extends('layouts.app')

@section('title', 'Issues')

@section('content')
    <h1>Issues</h1>

    <div class="card">
        <form method="get" action="{{ route('issues.index') }}" class="filters">
            <div class="field">
                <label for="filter_status">Status</label>
                <select id="filter_status" name="status">
                    <option value="">Any</option>
                    @foreach (['open', 'in_progress', 'resolved', 'closed'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ str_replace('_', ' ', $s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="filter_priority">Priority</label>
                <select id="filter_priority" name="priority">
                    <option value="">Any</option>
                    @foreach (['low', 'medium', 'high', 'urgent'] as $p)
                        <option value="{{ $p }}" @selected(request('priority') === $p)>{{ ucfirst($p) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="filter_category">Category</label>
                <input type="text" id="filter_category" name="category" value="{{ request('category') }}" placeholder="e.g. Billing">
            </div>
            <div class="field">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Priority</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Summary</th>
                        <th>Next step</th>
                        <th>Escalation</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($issues as $issue)
                        <tr>
                            <td class="cell-clip-wide">
                                <a href="{{ route('issues.show', $issue) }}" title="{{ $issue->title }}">{{ $issue->title }}</a>
                            </td>
                            <td>
                                <span class="badge {{ in_array($issue->priority, ['high', 'urgent'], true) ? 'high' : '' }}">{{ $issue->priority }}</span>
                            </td>
                            <td class="cell-clip" title="{{ $issue->category }}">{{ $issue->category }}</td>
                            <td>{{ str_replace('_', ' ', $issue->status) }}</td>
                            <td class="cell-clip-wide" title="{{ $issue->summary }}">{{ $issue->summary ?? '—' }}</td>
                            <td class="cell-clip-wide" title="{{ $issue->suggested_next_action }}">{{ $issue->suggested_next_action ?? '—' }}</td>
                            <td>
                                @if ($issue->is_escalated)
                                    <span class="badge escalation">Yes</span>
                                @else
                                    <span class="meta">No</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        @php
                            $hasFilters = filled(request('status')) || filled(request('category')) || filled(request('priority'));
                        @endphp
                        <tr>
                            <td colspan="7" class="meta">
                                @if ($hasFilters)
                                    No issues match these filters.
                                    <a href="{{ route('issues.index') }}">Clear filters</a>
                                    or
                                @else
                                    No issues yet.
                                @endif
                                <a href="{{ route('issues.create') }}">Create an issue</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($issues->hasPages())
            <div class="pagination" style="display:flex; gap:1rem; align-items:center;">
                @if ($issues->onFirstPage())
                    <span class="disabled">Previous</span>
                @else
                    <a href="{{ $issues->appends(request()->query())->previousPageUrl() }}">Previous</a>
                @endif
                <span class="meta">Page {{ $issues->currentPage() }} of {{ $issues->lastPage() }}</span>
                @if ($issues->hasMorePages())
                    <a href="{{ $issues->appends(request()->query())->nextPageUrl() }}">Next</a>
                @else
                    <span class="disabled">Next</span>
                @endif
            </div>
        @endif
    </div>
@endsection
