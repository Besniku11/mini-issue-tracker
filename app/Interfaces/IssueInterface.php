<?php

namespace App\Interfaces;

use App\Models\Issue;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface IssueInterface extends BaseInterface
{
    public function getFiltered(array $filters, int $perPage = 10): LengthAwarePaginator;

    public function findDetail(int $issueId): Issue;

    public function syncTags(int $issueId, array $tagIds): Issue;

    public function attachTag(int $issueId, int $tagId): Issue;

    public function detachTag(int $issueId, int $tagId): Issue;
}
