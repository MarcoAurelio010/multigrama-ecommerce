<?php

namespace App\Services;

use App\Models\Produtos;
use App\Repositories\ProdutoRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ProdutoService extends AbstractService
{
    /** @var ProdutoRepository */
    public $productRepository;

    /**
     * ProdutoService constructor
     * @param ProdutoRepository
     */
    public function __construct(ProdutoRepository $productRepository)
    {
        $this->productRepository = $productRepository;
        parent::__construct($productRepository);
    }

    /**
     * @param array $data
     * @return Produtos $produto
     */
    public function create(array $data): Produtos
    {
        return $this->productRepository->createProduto($data);
    }

    /**
     * @return Collection
     */
    public function all(): Collection
    {
        return $this->productRepository->all();
    }

    /**
     * @param string $field
     * @param string $order
     * @return Builder
     */
    public function orderBy(string $field, string $order = 'asc', bool $returnBuilder = false, Builder $queryBuilder = null)
    {
        return $this->productRepository->orderBy($field, $order, $returnBuilder, $queryBuilder);
    }

    /**
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function getQuery(Builder $queryBuilder)
    {
        return $this->productRepository->getQuery($queryBuilder);
    }

    /**
     * @return Builder
     */
    public function query(): Builder
    {
        return $this->productRepository->query();
    }

    /**
     * @param Builder $queryBuilder
     * @param bool $returnBuilder
     * @return Collection|Builder
     */
    public function withImagesProduct($queryBuilder = null, bool $returnBuilder = false)
    {
        return $this->productRepository->withImagesProduct($queryBuilder, $returnBuilder);
    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function findWithRelations(int $id)
    {
        return $this->productRepository->findWithRelations($id);
    }

    public function whereCategory($categoriaId = null, Builder $queryBuilder = null)
    {
        return $this->productRepository->whereCategory($categoriaId, $queryBuilder);
    }

    /**
     * @param Builder $queryBuilder
     * @param int $categoryId
     * @return Builder
     */
    public function searchWithCategory(Builder $queryBuilder, int $categoryId): Builder
    {
        $queryBuilder->whereHas('categorias', function ($query) use ($categoryId) {
            $query->where('id_categoria', '=', $categoryId);
        });
        return $queryBuilder;
    }

    /**
     * @param int $limit
     * @param Builder $queryBuilder
     * @return Collection|Builder
     */
    public function limit(int $limit, bool $returnBuilder = false, $queryBuilder = null)
    {
        return $this->productRepository->limit($limit, $returnBuilder, $queryBuilder);
    }

    /**
     * @param Builder $queryBuilder
     * @param array $finalPrice
     * @return Builder
     */
    public function priceFilter(Builder $queryBuilder, array $finalPrice)
    {
        if ($finalPrice > 0) {
            return $queryBuilder->whereBetween('preco', [$finalPrice[0], $finalPrice[1]]);
        }
        return $queryBuilder;
    }

    /**
     * @param array $filters
     * @param bool $returnBuilder
     * @return Collection|Builder
     */
    public function filters(array $filters, bool $returnBuilder = true)
    {
        $queryBuilder = $this->productRepository->query();
        $queryBuilder->whereHas('combinados', function ($query) use ($filters) {
            foreach ($filters as $attributeId => $valueId) {
                $query->where('combinacao_atributos', 'like', "%\"$attributeId\":$valueId%");
            }
        });

        if ($returnBuilder) {
            return $queryBuilder;
        }

        return $this->getQuery($queryBuilder);
    }

    /**
     * @param string $column
     * @param string|int $value
     * @param Builder $queryBuilder
     * @return Collection|Builder
     */
    public function search(string $column, $value, $returnBuilder = false, $queryBuilder = null)
    {
        if (blank($queryBuilder)) {
            $queryBuilder = $this->productRepository->query();
        }
        $queryBuilder->where($column, 'like', "%$value%");

        if ($returnBuilder) {
            return $queryBuilder;
        }

        return $this->getQuery($queryBuilder);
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
            $queryBuilder = $this->productRepository->query();
        }
        $queryBuilder->with($relations);

        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->productRepository->getQuery($queryBuilder);
    }
}
