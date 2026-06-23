@csrf

<div class="form-grid">
    <label class="field span-2">
        <span>Name</span>
        <input type="text" name="name" value="{{ old('name', $project->name ?? '') }}" required>
        @error('name') <small class="field-error">{{ $message }}</small> @enderror
    </label>

    <label class="field">
        <span>Start date</span>
        <input type="date" name="start_date" value="{{ old('start_date', $project->start_date?->format('Y-m-d') ?? '') }}">
        @error('start_date') <small class="field-error">{{ $message }}</small> @enderror
    </label>

    <label class="field">
        <span>Deadline</span>
        <input type="date" name="deadline" value="{{ old('deadline', $project->deadline?->format('Y-m-d') ?? '') }}">
        @error('deadline') <small class="field-error">{{ $message }}</small> @enderror
    </label>

    <label class="field span-2">
        <span>Description</span>
        <textarea name="description" rows="6">{{ old('description', $project->description ?? '') }}</textarea>
        @error('description') <small class="field-error">{{ $message }}</small> @enderror
    </label>
</div>

<div class="form-actions">
    <a class="btn secondary" href="{{ route('projects.index') }}">Cancel</a>
    <button class="btn primary" type="submit">{{ $submitLabel }}</button>
</div>
