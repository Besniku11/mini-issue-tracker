<?php

namespace App\Repositories;

use App\Interfaces\CommentInterface;
use App\Models\Comment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CommentRepository extends BaseRepository implements CommentInterface
{
    public function __construct(Comment $model)
    {
        parent::__construct($model);
    }

    public function paginateForIssue(int $issueId, int $perPage = 10): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->where('issue_id', $issueId)
            ->latest()
            ->paginate($perPage);
    }

    public function createForIssue(int $issueId, array $data): Comment
    {
        return $this->model->newQuery()
            ->create([...$data, 'issue_id' => $issueId]);
    }
}
