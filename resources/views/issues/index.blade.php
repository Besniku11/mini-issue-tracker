@extends('layouts.app')

@section('title', 'Issues')

@section('content')
    <section class="page-header">
        <div>
            <p class="eyebrow">Issues</p>
            <h1>Issue board</h1>
        </div>
        <a class="btn primary" href="{{ route('issues.create') }}">New issue</a>
    </section>

    <section class="panel filter-panel">
        <form class="filter-form" method="GET" action="{{ route('issues.index') }}">
            <label class="field">
                <span>Status</span>
                <select name="status">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <label class="field">
                <span>Priority</span>
                <select name="priority">
                    <option value="">All priorities</option>
                    @foreach ($priorities as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['priority'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <label class="field">
                <span>Tag</span>
                <select name="tag_id">
                    <option value="">All tags</option>
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->id }}" @selected((int) ($filters['tag_id'] ?? 0) === $tag->id)>{{ $tag->name }}</option>
                    @endforeach
                </select>
            </label>

            <div class="filter-actions">
                <button class="btn primary" type="submit">Apply filters</button>
                <a class="btn secondary" href="{{ route('issues.index') }}">Reset</a>
            </div>
        </form>
    </section>

    <section class="panel">
        @if ($issues->count())
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Issue</th>
                            <th>Project</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Due date</th>
                            <th>Tags</th>
                            <th class="actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($issues as $issue)
                            <tr>
                                <td>
                                    <a href="{{ route('issues.show', $issue) }}">{{ $issue->title }}</a>
                                    <span class="muted block">{{ \Illuminate\Support\Str::limit($issue->description, 70) ?: 'No description' }}</span>
                                </td>
                                <td><a class="link" href="{{ route('projects.show', $issue->project) }}">{{ $issue->project->name }}</a></td>
                                <td><span class="badge status-{{ str_replace('_', '-', $issue->status) }}">{{ $statuses[$issue->status] }}</span></td>
                                <td><span class="badge priority-{{ $issue->priority }}">{{ $priorities[$issue->priority] }}</span></td>
                                <td>{{ $issue->due_date?->format('M d, Y') ?? 'No due date' }}</td>
                                <td>
                                    <div class="tag-list compact">
                                        @forelse ($issue->tags as $tag)
                                            <span class="tag-dot" style="--tag-color: {{ $tag->color ?? '#64748b' }}">{{ $tag->name }}</span>
                                        @empty
                                            <span class="muted">No tags</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="actions">
                                    <a class="link" href="{{ route('issues.edit', $issue) }}">Edit</a>
                                    <form method="POST" action="{{ route('issues.destroy', $issue) }}" onsubmit="return confirm('Delete this issue?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="link danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @include('partials.pagination', ['paginator' => $issues])
        @else
            <div class="empty-state">
                <h2>No issues found</h2>
                <p>Create a new issue or adjust the active filters.</p>
                <a class="btn primary" href="{{ route('issues.create') }}">Create issue</a>
            </div>
        @endif
    </section>
@endsection
