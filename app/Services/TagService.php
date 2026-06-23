<?php

namespace App\Services;

use App\Interfaces\TagInterface;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Collection;

class TagService
{
    public function __construct(private readonly TagInterface $repository) {}

    public function getTagList(): Collection
    {
        return $this->repository->getOrdered();
    }

    public function createTag(array $data): Tag
    {
        return $this->repository->create($data);
    }
}
