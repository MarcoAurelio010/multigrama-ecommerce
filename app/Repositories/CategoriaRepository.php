<?php

namespace App\Repositories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class CategoriaRepository extends RepositoryAbstract
{
    public function __construct(Categoria $category)
    {
        parent::__construct($category);
    }

    /**
     * @param Builder|null $queryBuilder
     * @param bool $returnBuilder
     * @return Builder|Collection
     */
    public function whereWithoutSubCategories($queryBuilder = null,  bool $returnBuilder = true)
    {
        if (blank($queryBuilder)) {
            $queryBuilder = $this->query();
        }
        $queryBuilder->where('parent_id', null);

        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->getQuery($queryBuilder);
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

    /**
     * @param string $field
     * @param string $order
     * @param Builder|null $queryBuilder
     * @param bool $returnBuilder
     * @return Collection|Builder
     */
    public function orderBy(string $field, string $order, bool $returnBuilder, $queryBuilder)
    {
        if ($queryBuilder) {
            $queryBuilder->orderBy($field, $order);
        } else {
            $queryBuilder = $this->model->orderBy($field, $order);
        }

        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->getQuery($queryBuilder);
    }

    /**
     * @param int $limit
     * @param Builder|null $queryBuilder
     * @return Collection
     */
    public function limit(int $limit, $queryBuilder)
    {
        if (!blank($queryBuilder)) {
            $queryBuilder->limit($limit);
        } else {
            $queryBuilder = $this->model->limit($limit);
        }
        return $this->getQuery($queryBuilder);
    }
}
