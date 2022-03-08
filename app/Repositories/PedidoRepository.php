<?php

namespace App\Repositories;

use App\Models\Pedidos;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class PedidoRepository extends RepositoryAbstract
{
    /**
     * PedidoRepository constructor
     * @param Pedidos $order
     */
    public function __construct(Pedidos $order)
    {
        parent::__construct($order);
    }

    /**
     * @param string $field
     * @param string|int $value
     * @param string $operator
     * @param bool $returnBuilder
     * @param Builder $queryBuilder
     * @return Collection|Builder
     */
    public function search(string $field, string $operator, $value,  bool $returnBuilder = false, $queryBuilder = null)
    {
        if (blank($queryBuilder)) {
            $queryBuilder = $this->model->query();
        }
        $queryBuilder->where($field, $operator, $value);

        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->getQuery($queryBuilder);
    }

    /**
     * @return Collection
     */
    public function getOpenOrders()
    {
        return $this->model->whereIn('status', Pedidos::STATUS_OPEN_ORDERS)->get();
    }

    /**
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function getQuery(Builder $queryBuilder)
    {
        return $queryBuilder->orderBy('created_at', 'desc')->get();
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
     * @return float
     */
    public function sumSales(Builder $queryBuilder = null)
    {
        if (filled($queryBuilder)) {
            return $queryBuilder->sum('preco_total');
        }
        return $this->model->sum('preco_total');
    }

    /**
     * @param Builder $queryBuilder
     * @return float
     */
    public function averageSales($queryBuilder = null)
    {
        if (filled($queryBuilder)) {
            return $queryBuilder->average('preco_total');
        }
        return $this->model->average('preco_total');
    }
}
