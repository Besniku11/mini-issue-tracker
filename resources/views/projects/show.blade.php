@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <section class="task-detail-card">
        <div class="task-panel-head">
            <div>
                <p class="eyebrow">Project detail</p>
                <h1>{{ $project->name }}</h1>
                <p class="muted">{{ $project->description ?: 'No description provided.' }}</p>
            </div>
            <div class="button-row">
                <a class="btn secondary" href="{{ route('projects.edit', $project) }}">Edit</a>
                <a class="btn primary" href="{{ route('issues.create', ['project_id' => $project->id]) }}">New issue</a>
            </div>
        </div>

        <div class="task-meta-grid">
            <div class="task-meta-row">
                <span>Start date</span>
                <strong>{{ $project->start_date?->format('M d, Y') ?? 'Not set' }}</strong>
            </div>
            <div class="task-meta-row">
                <span>Deadline</span>
                <strong>{{ $project->deadline?->format('M d, Y') ?? 'Not set' }}</strong>
            </div>
            <div class="task-meta-row">
                <span>Issues</span>
                <strong>{{ $project->issues->count() }}</strong>
            </div>
        </div>

        <div class="task-section">
            <div class="section-heading">
                <h2>Project issues</h2>
            </div>

            @if ($project->issues->count())
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Issue</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Due date</th>
                                <th>Tags</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($project->issues as $issue)
                                <tr>
                                    <td><a href="{{ route('issues.show', $issue) }}">{{ $issue->title }}</a></td>
                                    <td><span class="badge status-{{ str_replace('_', '-', $issue->status) }}">{{ App\Models\Issue::STATUSES[$issue->status] }}</span></td>
                                    <td><span class="badge priority-{{ $issue->priority }}">{{ App\Models\Issue::PRIORITIES[$issue->priority] }}</span></td>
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
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <h2>No issues yet</h2>
                    <p>Create an issue for this project.</p>
                    <a class="btn primary" href="{{ route('issues.create', ['project_id' => $project->id]) }}">Create issue</a>
                </div>
            @endif
        </div>
    </section>
@endsection
