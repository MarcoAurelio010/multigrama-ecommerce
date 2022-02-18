<?php

namespace App\Repositories;

use App\Models\ProdutosCombinados;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ProdutoCombinadoRepository extends RepositoryAbstract
{
    public function __construct(ProdutosCombinados $productCombined)
    {
        parent::__construct($productCombined);
    }

    /**
     * @return Builder
     */
    public function query(): Builder
    {
        return $this->model->query();
    }

    /**
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function getQuery(Builder $queryBuilder): Collection
    {
        $queryBuilder = $this->whereInventoryAndStatus($queryBuilder);
        return $queryBuilder->get();
    }

    /**
     * @param Builder $queryBuilder
     * @return Builder $queryBuilder
     */
    public function whereInventoryAndStatus(Builder $queryBuilder = null): Builder
    {
        if (blank($queryBuilder)) {
            return $this->model->where('qtd_estoque', '>', 0)
                ->where('status', '=', ProdutosCombinados::STATUS_ACTIVE);
        }
        return $queryBuilder->where('qtd_estoque', '>', 0)
            ->where('status', '=', ProdutosCombinados::STATUS_ACTIVE);
    }

    /**
     * @param string $relevanceOrdering
     * @param Builder $queryBuilder
     * @return Builder $queryBuilder
     */
    public function relevanceOrdering(string $relevanceOrdering, Builder $queryBuilder = null): Builder
    {
        if (blank($queryBuilder)) {
            return $this->model->whereHas('produto', function ($query) use ($relevanceOrdering) {
                $query->orderBy('relevancia', $relevanceOrdering);
            });
        }
        return $queryBuilder->whereHas('produto', function ($query) use ($relevanceOrdering) {
            $query->orderBy('relevancia', $relevanceOrdering);
        });
    }

    /**
     * @param string $aZOrdering
     * @param Builder $queryBuilder
     * @return Builder $queryBuilder
     */
    public function aZOrdering(string $aZOrdering, Builder $queryBuilder = null): Builder
    {
        if (blank($queryBuilder)) {
            return $this->model->orderBy('nome', $aZOrdering);
        }
        return $queryBuilder->orderBy('nome', $aZOrdering);
    }

    /**
     * @param string $column
     * @param string $operador
     * @param string|int $value
     * @param bool $returnQuery
     * @param Builder $queryBuilder
     * @return Collection|Builder
     */
    public function where($column, $operator, $value, $returnQuery = false, $queryBuilder = null)
    {
        if (!blank($queryBuilder)) {
            $queryBuilder = $queryBuilder->where($column, $operator, $value);
        } else {
            $queryBuilder = $this->model->where($column, $operator, $value);
        }

        if ($returnQuery) {
            return $queryBuilder;
        }
        return $this->getQuery($queryBuilder);
    }

    /**
     * @param string|array $relations
     * @param Builder $queryBuilder
     * @return Collection|Builder
     */
    public function with($relations, $returnQuery = false, $queryBuilder = null)
    {
        if (!blank($queryBuilder)) {
            $queryBuilder = $queryBuilder->with($relations);
        } else {
            $queryBuilder = $this->model->with($relations);
        }

        if ($returnQuery) {
            return $queryBuilder;
        }
        return $this->getQuery($queryBuilder);
    }
}
