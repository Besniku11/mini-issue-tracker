@extends('layouts.app')

@section('title', 'Create Project')

@section('content')
    <section class="page-header">
        <div>
            <p class="eyebrow">Projects</p>
            <h1>Create project</h1>
        </div>
    </section>

    <form class="panel form-panel" method="POST" action="{{ route('projects.store') }}">
        @include('projects.partials.form', [
            'project' => new App\Models\Project(),
            'submitLabel' => 'Create project',
        ])
    </form>
@endsection
