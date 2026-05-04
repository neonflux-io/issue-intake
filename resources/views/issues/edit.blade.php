@extends('layouts.app')

@section('title', 'Edit issue')

@section('content')
    <h1>Edit issue</h1>

    <div class="card">
        @if ($errors->any())
            <div class="error-summary" role="alert">
                <strong>Couldn't save — check these:</strong>
                <ul>
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="post" action="{{ route('issues.update', $issue) }}">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" value="{{ old('title', $issue->title) }}" required maxlength="255">
                @error('title')<div class="errors">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="description">Description <span class="meta">(min. 10 characters)</span></label>
                <textarea id="description" name="description" required minlength="10" maxlength="10000">{{ old('description', $issue->description) }}</textarea>
                @error('description')<div class="errors">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="category">Category</label>
                <input type="text" id="category" name="category" value="{{ old('category', $issue->category) }}" required maxlength="100">
                @error('category')<div class="errors">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="priority">Priority</label>
                <select id="priority" name="priority" required>
                    @foreach (['low', 'medium', 'high', 'urgent'] as $p)
                        <option value="{{ $p }}" @selected(old('priority', $issue->priority) === $p)>{{ ucfirst($p) }}</option>
                    @endforeach
                </select>
                @error('priority')<div class="errors">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    @foreach (['open', 'in_progress', 'resolved', 'closed'] as $s)
                        <option value="{{ $s }}" @selected(old('status', $issue->status) === $s)>{{ str_replace('_', ' ', $s) }}</option>
                    @endforeach
                </select>
                @error('status')<div class="errors">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="due_at">Due (optional)</label>
                <input type="datetime-local" id="due_at" name="due_at" value="{{ old('due_at', $issue->due_at?->format('Y-m-d\TH:i')) }}">
                @error('due_at')<div class="errors">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('issues.show', $issue) }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection
