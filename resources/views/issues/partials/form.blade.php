@csrf

@php
    $selectedTagIds = collect(old('tag_ids', $issue->exists ? $issue->tags->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
@endphp

<div class="form-grid">
    <label class="field span-2">
        <span>Project</span>
        <select name="project_id" required>
            <option value="">Select project</option>
            @foreach ($projects as $project)
                <option value="{{ $project->id }}" @selected((int) old('project_id', $issue->project_id) === $project->id)>
                    {{ $project->name }}
                </option>
            @endforeach
        </select>
        @error('project_id') <small class="field-error">{{ $message }}</small> @enderror
    </label>

    <label class="field span-2">
        <span>Title</span>
        <input type="text" name="title" value="{{ old('title', $issue->title) }}" required>
        @error('title') <small class="field-error">{{ $message }}</small> @enderror
    </label>

    <label class="field">
        <span>Status</span>
        <select name="status" required>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $issue->status ?? 'open') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <small class="field-error">{{ $message }}</small> @enderror
    </label>

    <label class="field">
        <span>Priority</span>
        <select name="priority" required>
            @foreach ($priorities as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', $issue->priority ?? 'medium') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('priority') <small class="field-error">{{ $message }}</small> @enderror
    </label>

    <label class="field">
        <span>Due date</span>
        <input type="date" name="due_date" value="{{ old('due_date', $issue->due_date?->format('Y-m-d') ?? '') }}">
        @error('due_date') <small class="field-error">{{ $message }}</small> @enderror
    </label>

    <label class="field span-2">
        <span>Description</span>
        <textarea name="description" rows="6">{{ old('description', $issue->description) }}</textarea>
        @error('description') <small class="field-error">{{ $message }}</small> @enderror
    </label>

    <div class="field span-2">
        <span>Tags</span>
        <div class="checkbox-grid">
            @forelse ($tags as $tag)
                <label class="check-card">
                    <input type="checkbox" name="tag_ids[]" value="{{ $tag->id }}" @checked(in_array($tag->id, $selectedTagIds, true))>
                    <span class="tag-dot" style="--tag-color: {{ $tag->color ?? '#64748b' }}">{{ $tag->name }}</span>
                </label>
            @empty
                <p class="muted">No tags available yet.</p>
            @endforelse
        </div>
        @error('tag_ids') <small class="field-error">{{ $message }}</small> @enderror
        @error('tag_ids.*') <small class="field-error">{{ $message }}</small> @enderror
    </div>
</div>

<div class="form-actions">
    <a class="btn secondary" href="{{ route('issues.index') }}">Cancel</a>
    <button class="btn primary" type="submit">{{ $submitLabel }}</button>
</div>
