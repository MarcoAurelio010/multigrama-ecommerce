<?php

namespace App\Services;

use App\Models\Pedidos;
use App\Repositories\PedidoRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class PedidoService extends AbstractService
{
    /** @var PedidoRepository */
    public $orderRepository;

    /**
     * AtributoService constructor
     * @param PedidoRepository
     */
    public function __construct(PedidoRepository $orderRepository)
    {
        $this->orderRepository = $orderRepository;
        parent::__construct($orderRepository);
    }

    /**
     * @param string $field
     * @param string $operator
     * @param string|int $value
     * @param bool $returnBuilder
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function search(string $field, string $operator, $value, bool $returnBuilder = false, $queryBuilder = null)
    {
        return $this->orderRepository->search($field, $operator, $value, $returnBuilder, $queryBuilder);
    }

    /**
     * @return Collection
     */
    public function getOpenOrders()
    {
        return $this->orderRepository->getOpenOrders();
    }

    /**
     * @param array $dateFilter
     * @return float
     */
    public function sumSales(array $dateFilter)
    {
        $queryBuilder = $this->getShippedAndDateFilter($dateFilter, true);
        return $this->orderRepository->sumSales($queryBuilder);
    }

    /**
     * @param array $dateFilter
     * @return float
     */
    public function averageSales(array $dateFilter)
    {
        $queryBuilder = $this->getShippedAndDateFilter($dateFilter, true);
        return $this->orderRepository->averageSales($queryBuilder);
    }

    /**
     * @param array $dateFilter
     * @param bool $returnBuilder
     * @param Builder $queryBuilder
     * @return Builder|Collection
     */
    public function getShippedAndDateFilter(array $dateFilter, bool $returnBuilder = false, Builder $queryBuilder = null)
    {
        if (blank($queryBuilder)) {
            $queryBuilder = $this->orderRepository->query();
        }
        $queryBuilder->whereBetween('created_at', [$dateFilter[0]->format('Y-m-d H:i:s'), $dateFilter[1]->format('Y-m-d H:i:s')])
        ->where('status', '=', Pedidos::STATUS_ORDER_SENT);

        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->orderRepository->getQuery($queryBuilder);
    }

    /**
     * @param string|array $relations
     * @param bool $returnBuilder
     * @param Builder $queryBuilder
     * @return Builder|Collection
     */
    public function withRelation($relations, $returnBuilder = false, $queryBuilder = null)
    {
        if (blank($queryBuilder)) {
            $queryBuilder = $this->orderRepository->query();
        }
        $queryBuilder->with($relations);

        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->orderRepository->getQuery($queryBuilder);
    }

    /**
     * @param string $field
     * @param array $value
     * @param bool $returnBuilder
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function whereIn(string $field, array $value, bool $returnBuilder = false, $queryBuilder = null)
    {
        if (blank($queryBuilder)) {
            $queryBuilder = $this->orderRepository->query();
        }
        $queryBuilder->whereIn($field, $value);

        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->orderRepository->getQuery($queryBuilder);
    }
}
