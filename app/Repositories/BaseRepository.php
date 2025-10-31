<?php

namespace App\Repositories;

use App\Repositories\Contracts\RepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

abstract class BaseRepository implements RepositoryInterface
{
    /**
     * The model instance.
     *
     * @var Model
     */
    protected Model $model;

    /**
     * The query builder instance.
     *
     * @var Builder
     */
    protected Builder $query;

    /**
     * Create a new repository instance.
     *
     * @param Model $model
     */
    public function __construct(Model $model)
    {
        $this->model = $model;
        $this->query = $model->newQuery();
    }

    /**
     * Reset the query builder.
     *
     * @return static
     */
    protected function resetQuery(): static
    {
        $this->query = $this->model->newQuery();
        return $this;
    }

    /**
     * Get all records.
     *
     * @param array $columns
     * @return Collection
     */
    public function all(array $columns = ['*']): Collection
    {
        $results = $this->query->get($columns);
        $this->resetQuery();
        return $results;
    }

    /**
     * Find a record by ID.
     *
     * @param int $id
     * @param array $columns
     * @return Model|null
     */
    public function find(int $id, array $columns = ['*']): ?Model
    {
        $result = $this->query->find($id, $columns);
        $this->resetQuery();
        return $result;
    }

    /**
     * Find a record or fail.
     *
     * @param int $id
     * @param array $columns
     * @return Model
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function findOrFail(int $id, array $columns = ['*']): Model
    {
        $result = $this->query->findOrFail($id, $columns);
        $this->resetQuery();
        return $result;
    }

    /**
     * Create a new record.
     *
     * @param array $data
     * @return Model
     */
    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    /**
     * Update a record.
     *
     * @param int|Model $id
     * @param array $data
     * @return Model
     */
    public function update(int|Model $id, array $data): Model
    {
        $model = $id instanceof Model ? $id : $this->findOrFail($id);
        $model->update($data);
        return $model->fresh();
    }

    /**
     * Delete a record.
     *
     * @param int|Model $id
     * @return bool
     */
    public function delete(int|Model $id): bool
    {
        $model = $id instanceof Model ? $id : $this->findOrFail($id);
        return $model->delete();
    }

    /**
     * Paginate results.
     *
     * @param int $perPage
     * @param array $columns
     * @return LengthAwarePaginator
     */
    public function paginate(int $perPage = 15, array $columns = ['*']): LengthAwarePaginator
    {
        $results = $this->query->paginate($perPage, $columns);
        $this->resetQuery();
        return $results;
    }

    /**
     * Get records with relationships.
     *
     * @param array|string $relations
     * @return static
     */
    public function with(array|string $relations): static
    {
        $this->query->with($relations);
        return $this;
    }

    /**
     * Add a where clause.
     *
     * @param string $column
     * @param mixed $operator
     * @param mixed $value
     * @return static
     */
    public function where(string $column, mixed $operator = null, mixed $value = null): static
    {
        $this->query->where($column, $operator, $value);
        return $this;
    }

    /**
     * Add an order by clause.
     *
     * @param string $column
     * @param string $direction
     * @return static
     */
    public function orderBy(string $column, string $direction = 'asc'): static
    {
        $this->query->orderBy($column, $direction);
        return $this;
    }

    /**
     * Get a fresh query builder instance.
     *
     * @return Builder
     */
    public function query(): Builder
    {
        return $this->model->newQuery();
    }
}

