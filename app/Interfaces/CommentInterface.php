<?php

namespace App\Interfaces;

use App\Models\Comment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CommentInterface extends BaseInterface
{
    public function paginateForIssue(int $issueId, int $perPage = 10): LengthAwarePaginator;

    public function createForIssue(int $issueId, array $data): Comment;
}
