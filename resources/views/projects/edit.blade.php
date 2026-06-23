@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
    <section class="page-header">
        <div>
            <p class="eyebrow">Projects</p>
            <h1>Edit project</h1>
        </div>
        <a class="btn secondary" href="{{ route('projects.show', $project) }}">Back to project</a>
    </section>

    <form class="panel form-panel" method="POST" action="{{ route('projects.update', $project) }}">
        @method('PUT')
        @include('projects.partials.form', [
            'project' => $project,
            'submitLabel' => 'Save changes',
        ])
    </form>
@endsection
