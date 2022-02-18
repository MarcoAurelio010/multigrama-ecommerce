<?php

namespace App\Services;

use App\Repositories\RepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;

abstract class AbstractService
{
    /** @var RepositoryInterface */
    public $repository;

    public function __construct(RepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @param array $data
     * @return Model
     */
    public function create(array $data)
    {
        return $this->repository->create($data);
    }

    /**
     * @param Model|int $model
     * @param array $data
     * @return Model|null
     */
    public function update($model, array $data)
    {
        if (is_int($model)) {
            $model = $this->find($model);
        }
        if (blank($model)) {
            return null;
        }
        return $this->repository->update($model, $data);
    }

    /**
     * @param Model|int $model
     * @return string|null
     */
    public function delete($model)
    {
        if (is_int($model)) {
            $model = $this->find($model);
        }
        if (blank($model)) {
            return null;
        }
        return $this->repository->delete($model);
    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function find(int $id)
    {
        try {
            return $this->repository->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            return null;
        }
    }
}
