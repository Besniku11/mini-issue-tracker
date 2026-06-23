<?php

namespace App\Services;

use App\Interfaces\CommentInterface;
use App\Models\Comment;
use App\Models\Issue;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CommentService
{
    public function __construct(private readonly CommentInterface $repository) {}

    public function getIssueComments(Issue $issue, int $perPage = 5): LengthAwarePaginator
    {
        return $this->repository->paginateForIssue($issue->id, $perPage);
    }

    public function createIssueComment(Issue $issue, array $data): Comment
    {
        return $this->repository->createForIssue($issue->id, $data);
    }
}
