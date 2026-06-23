@extends('layouts.app')

@section('title', $issue->title)

@section('content')
    <section class="task-detail-card">
        <div class="task-panel-head">
            <div>
                <p class="eyebrow">Issue detail</p>
                <h1>{{ $issue->title }}</h1>
                <p class="muted">
                    In <a class="link" href="{{ route('projects.show', $issue->project) }}">{{ $issue->project->name }}</a>
                </p>
            </div>
            <div class="button-row">
                <a class="btn secondary" href="{{ route('issues.edit', $issue) }}">Edit</a>
                <a class="btn primary" href="{{ route('issues.index') }}">All issues</a>
            </div>
        </div>

        <div class="task-meta-grid">
            <div class="task-meta-row">
                <span>Status</span>
                <strong><span class="badge status-{{ str_replace('_', '-', $issue->status) }}">{{ App\Models\Issue::STATUSES[$issue->status] }}</span></strong>
            </div>
            <div class="task-meta-row">
                <span>Priority</span>
                <strong><span class="badge priority-{{ $issue->priority }}">{{ App\Models\Issue::PRIORITIES[$issue->priority] }}</span></strong>
            </div>
            <div class="task-meta-row">
                <span>Due date</span>
                <strong>{{ $issue->due_date?->format('M d, Y') ?? 'Not set' }}</strong>
            </div>
        </div>

        <div class="task-content-grid">
            <section class="task-section">
                <div class="section-heading">
                    <h2>Description</h2>
                </div>
                <p class="body-copy">{{ $issue->description ?: 'No description provided.' }}</p>
            </section>

            <section class="task-section">
                <div id="issue-tags-wrapper">
                    @include('issues.partials.tags', ['issue' => $issue, 'tags' => $tags])
                </div>
            </section>
        </div>

        <section class="task-section" id="comments-section" data-comments-url="{{ route('issues.comments.index', $issue) }}" data-store-url="{{ route('issues.comments.store', $issue) }}">
            <div class="section-heading">
                <h2>Comments</h2>
                <span class="muted">Loaded with AJAX</span>
            </div>

            <form id="comment-form" class="comment-form">
                <div class="form-grid">
                    <label class="field">
                        <span>Author name</span>
                        <input type="text" name="author_name">
                        <small class="field-error" data-error-for="author_name"></small>
                    </label>

                    <label class="field span-2">
                        <span>Comment</span>
                        <textarea name="body" rows="4"></textarea>
                        <small class="field-error" data-error-for="body"></small>
                    </label>
                </div>

                <div class="form-actions">
                    <button class="btn primary" type="submit">Add comment</button>
                </div>
            </form>

            <div id="comments-container" class="comments-container">
                <p class="muted">Loading comments...</p>
            </div>
        </section>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const tagWrapper = document.getElementById('issue-tags-wrapper');
            const commentsSection = document.getElementById('comments-section');
            const commentsContainer = document.getElementById('comments-container');
            const commentForm = document.getElementById('comment-form');

            const requestHeaders = {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            };

            const renderFieldErrors = (scope, errors) => {
                scope.querySelectorAll('[data-error-for]').forEach((node) => {
                    node.textContent = '';
                });

                Object.entries(errors || {}).forEach(([field, messages]) => {
                    const node = scope.querySelector(`[data-error-for="${field}"]`);
                    if (node) {
                        node.textContent = messages[0];
                    }
                });
            };

            const bindTagPanel = () => {
                const panel = document.getElementById('issue-tags-panel');
                if (!panel) {
                    return;
                }

                const form = panel.querySelector('[data-tag-form]');
                form?.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    renderFieldErrors(panel, {});

                    const response = await fetch(panel.dataset.attachUrl, {
                        method: 'POST',
                        headers: requestHeaders,
                        body: new FormData(form),
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        renderFieldErrors(panel, data.errors);
                        return;
                    }

                    tagWrapper.innerHTML = data.html;
                    bindTagPanel();
                });

                panel.querySelectorAll('[data-detach-url]').forEach((button) => {
                    button.addEventListener('click', async () => {
                        const response = await fetch(button.dataset.detachUrl, {
                            method: 'DELETE',
                            headers: requestHeaders,
                        });

                        const data = await response.json();
                        tagWrapper.innerHTML = data.html;
                        bindTagPanel();
                    });
                });
            };

            const bindCommentPagination = () => {
                commentsContainer.querySelectorAll('.ajax-pagination a').forEach((link) => {
                    link.addEventListener('click', (event) => {
                        event.preventDefault();
                        loadComments(link.href);
                    });
                });
            };

            const loadComments = async (url = commentsSection.dataset.commentsUrl) => {
                const response = await fetch(url, { headers: requestHeaders });
                const data = await response.json();
                commentsContainer.innerHTML = data.html;
                bindCommentPagination();
            };

            commentForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                renderFieldErrors(commentForm, {});

                const response = await fetch(commentsSection.dataset.storeUrl, {
                    method: 'POST',
                    headers: requestHeaders,
                    body: new FormData(commentForm),
                });

                const data = await response.json();

                if (!response.ok) {
                    renderFieldErrors(commentForm, data.errors);
                    return;
                }

                const list = commentsContainer.querySelector('#comment-list');
                if (list) {
                    list.insertAdjacentHTML('afterbegin', data.html);
                } else {
                    await loadComments();
                }

                commentForm.reset();
            });

            bindTagPanel();
            loadComments();
        });
    </script>
@endpush
