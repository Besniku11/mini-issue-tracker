<?php

namespace App\Repositories;

use App\Interfaces\TagInterface;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Collection;

class TagRepository extends BaseRepository implements TagInterface
{
    public function __construct(Tag $model)
    {
        parent::__construct($model);
    }

    public function getOrdered(): Collection
    {
        return $this->model->newQuery()
            ->orderBy('name')
            ->get();
    }

    public function findByName(string $name): ?Tag
    {
        return $this->model->newQuery()
            ->where('name', $name)
            ->first();
    }
}
