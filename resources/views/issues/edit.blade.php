@extends('layouts.app')

@section('title', 'Edit Issue')

@section('content')
    <section class="page-header">
        <div>
            <p class="eyebrow">Issues</p>
            <h1>Edit issue</h1>
        </div>
        <a class="btn secondary" href="{{ route('issues.show', $issue) }}">Back to issue</a>
    </section>

    <form class="panel form-panel" method="POST" action="{{ route('issues.update', $issue) }}">
        @method('PUT')
        @include('issues.partials.form', [
            'submitLabel' => 'Save changes',
        ])
    </form>
@endsection
