@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <section class="page-header">
        <div>
            <p class="eyebrow">Projects</p>
            <h1>Project workspace</h1>
        </div>
        <a class="btn primary" href="{{ route('projects.create') }}">New project</a>
    </section>

    <section class="panel">
        @if ($projects->count())
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Timeline</th>
                            <th>Issues</th>
                            <th class="actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            <tr>
                                <td>
                                    <strong>{{ $project->name }}</strong>
                                    <span class="muted block">{{ \Illuminate\Support\Str::limit($project->description, 90) ?: 'No description' }}</span>
                                </td>
                                <td>
                                    <span class="muted">
                                        {{ $project->start_date?->format('M d, Y') ?? 'No start' }}
                                        -
                                        {{ $project->deadline?->format('M d, Y') ?? 'No deadline' }}
                                    </span>
                                </td>
                                <td><span class="pill">{{ $project->issues_count }} issues</span></td>
                                <td class="actions">
                                    <a class="link" href="{{ route('projects.show', $project) }}">View</a>
                                    <a class="link" href="{{ route('projects.edit', $project) }}">Edit</a>
                                    <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Delete this project?')">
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

            @include('partials.pagination', ['paginator' => $projects])
        @else
            <div class="empty-state">
                <h2>No projects yet</h2>
                <p>Create the first project to start tracking issues.</p>
                <a class="btn primary" href="{{ route('projects.create') }}">Create project</a>
            </div>
        @endif
    </section>
@endsection
