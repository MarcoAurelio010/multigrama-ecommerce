<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;

abstract class RepositoryAbstract implements RepositoryInterface
{
    const MESSAGE_DELETE = "Delete success.";

    /** @var Model */
    public $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * @param int $id
     * @return Model $model
     */
    public function find(int $id): Model
    {
        $model = $this->model->find($id);
        return $model;
    }

    /**
     * @param int $id
     * @return Model $model
     * @throws ModelNotFoundException
     */
    public function findOrFail(int $id): Model
    {
        $model = $this->model->findOrFail($id);
        return $model;
    }

    /**
     * @param array $data
     * @return Model $model
     */
    public function create(array $data): Model
    {
        $model = $this->model->create($data);
        return $model;
    }

    /**
     * @param Model $model
     * @param array $data
     * @return Model $model
     */
    public function update(Model $model, array $data): Model
    {
        $model->update($data);
        return $model;
    }

    /**
     * @param Model $model
     * @return string
     */
    public function delete(Model $model): string
    {
        $model->delete();
        return self::MESSAGE_DELETE;
    }
}
