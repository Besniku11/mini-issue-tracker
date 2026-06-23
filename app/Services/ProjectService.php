<?php

namespace App\Services;

use App\Interfaces\ProjectInterface;
use App\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProjectService
{
    public function __construct(private readonly ProjectInterface $repository) {}

    public function getProjectList(int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->getPaginatedWithIssueCounts($perPage);
    }

    public function getProjectOptions(): Collection
    {
        return $this->repository->getOrdered();
    }

    public function getProject(int $id): Project
    {
        return $this->repository->findWithIssues($id);
    }

    public function createProject(array $data): Project
    {
        return $this->repository->create($data);
    }

    public function updateProject(Project $project, array $data): bool
    {
        return $this->repository->update($project, $data);
    }

    public function deleteProject(Project $project): bool
    {
        return $this->repository->delete($project);
    }
}
