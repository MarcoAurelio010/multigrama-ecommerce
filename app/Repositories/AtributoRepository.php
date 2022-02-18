<?php

namespace App\Repositories;

use App\Models\Atributos;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class AtributoRepository extends RepositoryAbstract
{
    public function __construct(Atributos $attribute)
    {
        parent::__construct($attribute);
    }

    /**
     * @return Collection
     */
    public function all(): Collection
    {
        return $this->model->all();
    }

    /**
     * @return Collection
     */
    public function allWithValues(): Collection
    {
        return $this->model->with('values.atributo')->get();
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
