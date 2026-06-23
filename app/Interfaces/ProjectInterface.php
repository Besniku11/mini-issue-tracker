<?php

namespace App\Interfaces;

use App\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProjectInterface extends BaseInterface
{
    public function getOrdered(): Collection;

    public function getPaginatedWithIssueCounts(int $perPage = 10): LengthAwarePaginator;

    public function findWithIssues(int $projectId): Project;
}
