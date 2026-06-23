<?php

namespace App\Services;

use App\Interfaces\IssueInterface;
use App\Models\Issue;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class IssueService
{
    public function __construct(private readonly IssueInterface $repository) {}

    public function getIssueList(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->getFiltered($filters, $perPage);
    }

    public function getIssue(int $id): Issue
    {
        return $this->repository->findDetail($id);
    }

    public function createIssue(array $data): Issue
    {
        $tagIds = $data['tag_ids'] ?? [];
        unset($data['tag_ids']);

        $issue = $this->repository->create($data);

        if ($tagIds !== []) {
            $this->repository->syncTags($issue->id, $tagIds);
        }

        return $this->repository->findDetail($issue->id);
    }

    public function updateIssue(Issue $issue, array $data): bool
    {
        $tagIds = $data['tag_ids'] ?? [];
        unset($data['tag_ids']);

        $updated = $this->repository->update($issue, $data);
        $this->repository->syncTags($issue->id, $tagIds);

        return $updated;
    }

    public function deleteIssue(Issue $issue): bool
    {
        return $this->repository->delete($issue);
    }

    public function attachTag(Issue $issue, int $tagId): Issue
    {
        return $this->repository->attachTag($issue->id, $tagId);
    }

    public function detachTag(Issue $issue, int $tagId): Issue
    {
        return $this->repository->detachTag($issue->id, $tagId);
    }
}
