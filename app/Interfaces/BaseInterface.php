<?php

namespace App\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BaseInterface
{
    public function all(array $columns = ['*'], array $relations = []): Collection;

    public function paginate(int $perPage = 15, array $columns = ['*'], array $relations = []): LengthAwarePaginator;

    public function findId(int $id, array $columns = ['*'], array $relations = []): Model;

    public function create(array $data): Model;

    public function update(Model|int $model, array $data): bool;

    public function delete(Model|int $model): bool;
}
