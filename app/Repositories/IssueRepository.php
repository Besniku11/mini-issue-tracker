<?php

namespace App\Repositories;

use App\Interfaces\IssueInterface;
use App\Models\Issue;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class IssueRepository extends BaseRepository implements IssueInterface
{
    public function __construct(Issue $model)
    {
        parent::__construct($model);
    }

    public function getFiltered(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->with(['project', 'tags'])
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['priority'] ?? null, fn ($query, $priority) => $query->where('priority', $priority))
            ->when($filters['tag_id'] ?? null, function ($query, $tagId) {
                $query->whereHas('tags', fn ($tagQuery) => $tagQuery->whereKey($tagId));
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findDetail(int $issueId): Issue
    {
        return $this->model->newQuery()
            ->with(['project', 'tags'])
            ->findOrFail($issueId);
    }

    public function syncTags(int $issueId, array $tagIds): Issue
    {
        $issue = $this->findDetail($issueId);
        $issue->tags()->sync($tagIds);

        return $issue->load('tags');
    }

    public function attachTag(int $issueId, int $tagId): Issue
    {
        $issue = $this->findDetail($issueId);
        $issue->tags()->syncWithoutDetaching([$tagId]);

        return $issue->load('tags');
    }

    public function detachTag(int $issueId, int $tagId): Issue
    {
        $issue = $this->findDetail($issueId);
        $issue->tags()->detach($tagId);

        return $issue->load('tags');
    }
}
