<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Issue;
use App\Services\CommentService;
use Illuminate\Http\JsonResponse;

class IssueCommentController extends Controller
{
    public function __construct(private readonly CommentService $commentService) {}

    public function index(Issue $issue): JsonResponse
    {
        $comments = $this->commentService->getIssueComments($issue);

        return response()->json([
            'html' => view('issues.partials.comments', [
                'comments' => $comments,
            ])->render(),
        ]);
    }

    public function store(StoreCommentRequest $request, Issue $issue): JsonResponse
    {
        $comment = $this->commentService->createIssueComment($issue, $request->validated());

        return response()->json([
            'message' => 'Comment added successfully.',
            'html' => view('issues.partials.comment', [
                'comment' => $comment,
            ])->render(),
        ], 201);
    }
}
