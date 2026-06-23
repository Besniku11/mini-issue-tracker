<?php

namespace App\Interfaces;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Collection;

interface TagInterface extends BaseInterface
{
    public function getOrdered(): Collection;

    public function findByName(string $name): ?Tag;
}
