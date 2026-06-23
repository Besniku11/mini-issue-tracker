<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttachIssueTagRequest;
use App\Models\Issue;
use App\Models\Tag;
use App\Services\IssueService;
use App\Services\TagService;
use Illuminate\Http\JsonResponse;

class IssueTagController extends Controller
{
    public function __construct(
        private readonly IssueService $issueService,
        private readonly TagService $tagService,
    ) {}

    public function store(AttachIssueTagRequest $request, Issue $issue): JsonResponse
    {
        $data = $request->validated();
        $issue = $this->issueService->attachTag($issue, (int) $data['tag_id']);

        return response()->json([
            'message' => 'Tag attached successfully.',
            'html' => view('issues.partials.tags', [
                'issue' => $issue,
                'tags' => $this->tagService->getTagList(),
            ])->render(),
        ]);
    }

    public function destroy(Issue $issue, Tag $tag): JsonResponse
    {
        $issue = $this->issueService->detachTag($issue, $tag->id);

        return response()->json([
            'message' => 'Tag detached successfully.',
            'html' => view('issues.partials.tags', [
                'issue' => $issue,
                'tags' => $this->tagService->getTagList(),
            ])->render(),
        ]);
    }
}
