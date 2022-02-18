<?php

namespace App\Repositories;

use App\Models\ProdutosPedidos;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ProdutoPedidoRepository extends RepositoryAbstract
{
    public function __construct(ProdutosPedidos $productOrder)
    {
        parent::__construct($productOrder);
    }

    /**
     * @return Builder $queryBuilder
     */
    public function query()
    {
        return $this->model->query();
    }

    public function getQuery($queryBuilder): Collection
    {
        return $queryBuilder->get();
    }
}
