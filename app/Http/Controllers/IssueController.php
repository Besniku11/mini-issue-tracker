<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIssueRequest;
use App\Http\Requests\UpdateIssueRequest;
use App\Models\Issue;
use App\Services\IssueService;
use App\Services\ProjectService;
use App\Services\TagService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class IssueController extends Controller
{
    public function __construct(
        private readonly IssueService $issueService,
        private readonly ProjectService $projectService,
        private readonly TagService $tagService,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(Issue::STATUSES))],
            'priority' => ['nullable', Rule::in(array_keys(Issue::PRIORITIES))],
            'tag_id' => ['nullable', 'integer', 'exists:tags,id'],
        ]);

        return view('issues.index', [
            'issues' => $this->issueService->getIssueList(array_filter($filters)),
            'statuses' => Issue::STATUSES,
            'priorities' => Issue::PRIORITIES,
            'tags' => $this->tagService->getTagList(),
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): View
    {
        return view('issues.create', [
            'issue' => new Issue([
                'project_id' => $request->integer('project_id') ?: null,
                'status' => 'open',
                'priority' => 'medium',
            ]),
            'projects' => $this->projectService->getProjectOptions(),
            'tags' => $this->tagService->getTagList(),
            'statuses' => Issue::STATUSES,
            'priorities' => Issue::PRIORITIES,
        ]);
    }

    public function store(StoreIssueRequest $request): RedirectResponse
    {
        $issue = $this->issueService->createIssue($request->validated());

        return redirect()
            ->route('issues.show', $issue)
            ->with('success', 'Issue created successfully.');
    }

    public function show(Issue $issue): View
    {
        return view('issues.show', [
            'issue' => $this->issueService->getIssue($issue->id),
            'tags' => $this->tagService->getTagList(),
        ]);
    }

    public function edit(Issue $issue): View
    {
        return view('issues.edit', [
            'issue' => $this->issueService->getIssue($issue->id),
            'projects' => $this->projectService->getProjectOptions(),
            'tags' => $this->tagService->getTagList(),
            'statuses' => Issue::STATUSES,
            'priorities' => Issue::PRIORITIES,
        ]);
    }

    public function update(UpdateIssueRequest $request, Issue $issue): RedirectResponse
    {
        $this->issueService->updateIssue($issue, $request->validated());

        return redirect()
            ->route('issues.show', $issue)
            ->with('success', 'Issue updated successfully.');
    }

    public function destroy(Issue $issue): RedirectResponse
    {
        $this->issueService->deleteIssue($issue);

        return redirect()
            ->route('issues.index')
            ->with('success', 'Issue deleted successfully.');
    }
}
