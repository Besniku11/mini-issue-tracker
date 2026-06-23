@extends('layouts.app')

@section('title', 'Create Issue')

@section('content')
    <section class="page-header">
        <div>
            <p class="eyebrow">Issues</p>
            <h1>Create issue</h1>
        </div>
    </section>

    <form class="panel form-panel" method="POST" action="{{ route('issues.store') }}">
        @include('issues.partials.form', [
            'submitLabel' => 'Create issue',
        ])
    </form>
@endsection
