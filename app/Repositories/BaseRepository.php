<?php

namespace App\Repositories;

use App\Interfaces\BaseInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class BaseRepository implements BaseInterface
{
    public function __construct(protected Model $model) {}

    public function all(array $columns = ['*'], array $relations = []): Collection
    {
        return $this->model->newQuery()
            ->with($relations)
            ->get($columns);
    }

    public function paginate(int $perPage = 15, array $columns = ['*'], array $relations = []): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->with($relations)
            ->latest()
            ->paginate($perPage, $columns);
    }

    public function findId(int $id, array $columns = ['*'], array $relations = []): Model
    {
        return $this->model->newQuery()
            ->with($relations)
            ->findOrFail($id, $columns);
    }

    public function create(array $data): Model
    {
        return $this->model->newQuery()->create($data);
    }

    public function update(Model|int $model, array $data): bool
    {
        $record = $model instanceof Model ? $model : $this->findId($model);

        return $record->update($data);
    }

    public function delete(Model|int $model): bool
    {
        $record = $model instanceof Model ? $model : $this->findId($model);

        return (bool) $record->delete();
    }
}
