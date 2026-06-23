@extends('layouts.app')

@section('title', 'Tags')

@section('content')
    <section class="page-header">
        <div>
            <p class="eyebrow">Tags</p>
            <h1>Tag library</h1>
        </div>
    </section>

    <div class="detail-grid">
        <section class="panel">
            <div class="section-heading">
                <h2>Create tag</h2>
            </div>

            <form method="POST" action="{{ route('tags.store') }}">
                @csrf
                <div class="form-grid">
                    <label class="field span-2">
                        <span>Name</span>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                        @error('name') <small class="field-error">{{ $message }}</small> @enderror
                    </label>

                    <label class="field">
                        <span>Color</span>
                        <input type="color" name="color" value="{{ old('color', '#2563eb') }}">
                        @error('color') <small class="field-error">{{ $message }}</small> @enderror
                    </label>
                </div>

                <div class="form-actions">
                    <button class="btn primary" type="submit">Create tag</button>
                </div>
            </form>
        </section>

        <section class="panel">
            <div class="section-heading">
                <h2>Existing tags</h2>
                <span class="muted">{{ $tags->count() }} total</span>
            </div>

            <div class="tag-list large">
                @forelse ($tags as $tag)
                    <span class="tag-chip static" style="--tag-color: {{ $tag->color ?? '#64748b' }}">{{ $tag->name }}</span>
                @empty
                    <span class="muted">No tags created yet.</span>
                @endforelse
            </div>
        </section>
    </div>
@endsection
