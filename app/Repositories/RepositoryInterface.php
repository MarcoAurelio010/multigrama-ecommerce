<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;

interface RepositoryInterface
{
    /**
     * @param int id
     * @return Model $model
     */
    public function find(int $id): Model;

    /**
     * @param int id
     * @return Model $model
     * @throws ModelNotFoundException
     */
    public function findOrFail(int $id): Model;

    /**
     * @param array $data
     * @return Model $model
     */
    public function create(array $data): Model;

    /**
     * @param Model $model
     * @param array $data
     * @return Model $model
     */
    public function update(Model $model, array $data): Model;

    /**
     * @param Model $model
     * @return string
     */
    public function delete(Model $model): string;
}
