@php
    $attachedTagIds = $issue->tags->pluck('id')->all();
    $availableTags = $tags->reject(fn ($tag) => in_array($tag->id, $attachedTagIds, true));
@endphp

<div id="issue-tags-panel" class="ajax-panel" data-attach-url="{{ route('issues.tags.store', $issue) }}">
    <div class="section-heading">
        <h2>Tags</h2>
        <span class="muted">{{ $issue->tags->count() }} attached</span>
    </div>

    <div class="tag-list">
        @forelse ($issue->tags as $tag)
            <span class="tag-chip" style="--tag-color: {{ $tag->color ?? '#64748b' }}">
                {{ $tag->name }}
                <button type="button" data-detach-url="{{ route('issues.tags.destroy', [$issue, $tag]) }}" aria-label="Detach {{ $tag->name }}">x</button>
            </span>
        @empty
            <span class="muted">No tags attached.</span>
        @endforelse
    </div>

    <form class="inline-form" data-tag-form>
        <label class="field">
            <span>Attach tag</span>
            <select name="tag_id" @disabled($availableTags->isEmpty())>
                <option value="">Select tag</option>
                @foreach ($availableTags as $tag)
                    <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                @endforeach
            </select>
            <small class="field-error" data-error-for="tag_id"></small>
        </label>
        <button class="btn secondary" type="submit" @disabled($availableTags->isEmpty())>Attach</button>
    </form>
</div>
