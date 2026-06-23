<?php

namespace App\Repositories;

use App\Interfaces\ProjectInterface;
use App\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProjectRepository extends BaseRepository implements ProjectInterface
{
    public function __construct(Project $model)
    {
        parent::__construct($model);
    }

    public function getOrdered(): Collection
    {
        return $this->model->newQuery()
            ->orderBy('name')
            ->get();
    }

    public function getPaginatedWithIssueCounts(int $perPage = 10): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->withCount('issues')
            ->latest()
            ->paginate($perPage);
    }

    public function findWithIssues(int $projectId): Project
    {
        return $this->model->newQuery()
            ->with(['issues' => fn ($query) => $query->with('tags')->latest()])
            ->findOrFail($projectId);
    }
}
