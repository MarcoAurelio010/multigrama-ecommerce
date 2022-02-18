<?php

namespace App\Repositories;

use App\Models\AtributosValues;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class AtributoValueRepository extends RepositoryAbstract
{
    public function __construct(AtributosValues $attributeValue)
    {
        parent::__construct($attributeValue);
    }

    /**
     * @return Collection
     */
    public function all(): Collection
    {
        return $this->model->all();
    }

    /**
     * @return Builder $queryBuilder
     */
    public function query()
    {
        return $this->model->query();
    }

    /**
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function getQuery(Builder $queryBuilder)
    {
        return $queryBuilder->get();
    }
}
