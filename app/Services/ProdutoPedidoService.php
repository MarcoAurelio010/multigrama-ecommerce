<?php

namespace App\Services;

use App\Repositories\ProdutoPedidoRepository;

class ProdutoPedidoService extends AbstractService
{
    /** @var ProdutoPedidoRepository */
    public $productOrderRepository;

    /**
     * ProdutoPedidoService constructor
     * @param PedidoRepository
     */
    public function __construct(ProdutoPedidoRepository $productOrderRepository)
    {
        $this->productOrderRepository = $productOrderRepository;
        parent::__construct($productOrderRepository);
    }

    public function bestSellingProduct($dateFilter)
    {
        $queryBuilder = $this->productOrderRepository->query();
        $queryBuilder->with(['produto.imagens' => function ($query) {
            $query->where('id_produto_combinado', '=', null);
        }])
            ->whereBetween('created_at', [$dateFilter[0]->format('Y-m-d H:i:s'), $dateFilter[1]->format('Y-m-d H:i:s')])
            ->select('id_produto')
            ->groupBy('id_produto')
            ->orderByRaw('count(*) desc')
            ->limit(1);

        $productOrder = $this->productOrderRepository->getQuery($queryBuilder)->first();
        
        if (filled($productOrder) && filled($productOrder->produto)) {
            return $productOrder->produto;
        }
        return null;
    }

    public function combinadoWasOrdered($combinadoId): bool {
        return $this->productOrderRepository->query()
            ->where('produto_combinado_id', $combinadoId)
            ->count() > 0;
    }


    /**
     * @param string $field
     * @param string $operator
     * @param string|int $value
     * @param bool $returnBuilder
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function where(string $field, string $operator, $value, bool $returnBuilder = false, $queryBuilder = null)
    {
        if (blank($queryBuilder)) {
            $queryBuilder = $this->productOrderRepository->query();
        }
        $queryBuilder->where($field, $operator, $value);

        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->productOrderRepository->getQuery($queryBuilder);
    }

    /**
     * @param string|array $relations
     * @param bool $returnBuilder
     * @param Builder $queryBuilder
     * @return Builder|Collection
     */
    public function with($relations, $returnBuilder = false, $queryBuilder = null)
    {
        if (blank($queryBuilder)) {
            $queryBuilder = $this->productOrderRepository->query();
        }
        $queryBuilder->with($relations);

        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->productOrderRepository->getQuery($queryBuilder);
    }
}
