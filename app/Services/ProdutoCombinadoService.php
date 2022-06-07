<?php

namespace App\Services;

use App\Models\ProdutosCombinados;
use App\Repositories\ProdutoCombinadoRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ProdutoCombinadoService extends AbstractService
{
    /** @var ProdutoCombinadoRepository */
    public $prodCombRepository;

    /**
     * ProdutoCombinadoService constructor
     * @param ProdutoCombinadoRepository
     */
    public function __construct(ProdutoCombinadoRepository $prodCombRepository)
    {
        $this->prodCombRepository = $prodCombRepository;
        parent::__construct($prodCombRepository);
    }

    /**
     * @return Builder
     */
    public function query(): Builder
    {
        return $this->prodCombRepository->query();
    }

    /**
     * @param array $filters
     * filters = [attribute_id => value_id] || filters = [attribute_id => [value_ids]]
     * @param bool $returnBuilder
     * true = return queryBuilder, false = return Collection
     * @return Collection|Builder
     */
    public function filters(array $filters, bool $returnBuilder = true)
    {
        $queryBuilder = $this->query();
        foreach ($filters as $attributeId => $valuesIds) {
            if (is_array($valuesIds)) {
                foreach ($valuesIds as $valueId) {
                    $queryBuilder->where('combinacao_atributos', 'like', "%$attributeId:$valueId%");
                }
            } else {
                $queryBuilder->where('combinacao_atributos', 'like', "%$attributeId:$valuesIds%");
            }
        }

        if ($returnBuilder) {
            return $queryBuilder;
        }

        return $this->getQuery($queryBuilder);
    }

    /**
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function getQuery(Builder $queryBuilder): Collection
    {
        return $this->prodCombRepository->getQuery($queryBuilder);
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
     * @param Builder $queryBuilder
     * @param int $subCategoryId
     * @return Builder
     */
    public function searchWithSubCategory(Builder $queryBuilder, int $subCategoryId): Builder
    {
        $queryBuilder->whereHas('produto', function ($query) use ($subCategoryId) {
            $query->where('id_sub_categoria', '=', $subCategoryId);
        });
        return $queryBuilder;
    }

    /**
     * @param Builder $queryBuilder
     * @param string $relevanceOrdering
     * @return Builder $queryBuilder
     */
    public function relevanceOrdering(Builder $queryBuilder, string $relevanceOrdering): Builder
    {
        return $this->prodCombRepository->relevanceOrdering($relevanceOrdering, $queryBuilder);
    }

    /**
     * @param Builder $queryBuilder
     * @param string $aZOrdering
     * @return Builder $queryBuilder
     */
    public function aZOrdering(Builder $queryBuilder, string $aZOrdering): Builder
    {
        return $this->prodCombRepository->aZOrdering($aZOrdering, $queryBuilder);
    }

    /**
     * @param Builder $queryBuilder
     * @param array $finalPrice
     * @return Builder
     */
    public function priceFilter(Builder $queryBuilder, array $finalPrice)
    {
        if (count($finalPrice) > 1) {
            return $queryBuilder->whereBetween('preco', [$finalPrice[0], $finalPrice[1]]);
        }
        return $queryBuilder;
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
        return $this->prodCombRepository->where($column, $operator, $value, $returnQuery, $queryBuilder);
    }

    /**
     * @param string|array $relations
     * @param Builder $queryBuilder
     * @return Collection|Builder
     */
    public function with($relations, $returnQuery = false, $queryBuilder = null)
    {
        return $this->prodCombRepository->with($relations, $returnQuery, $queryBuilder);
    }

    public function updateAtributos(ProdutosCombinados $model, array $data)
    {
        // Desnecessário produto_id, pois já existe relacionamento com produto_combinado_id
        // Usando para manter desenho do banco
        $corTamanhoAtributos = [];

        if (isset($data['cor_id'])) {
            $corTamanhoAtributos[] = [
                'produto_id' => $model->produto_id,
                'produto_combinado_id' => $model->id,
                'atributo_valor_id' => $data['cor_id'],
            ];
        }

        if (isset($data['tamanho_id'])) {
            $corTamanhoAtributos[] = [
                'produto_id' => $model->produto_id,
                'produto_combinado_id' => $model->id,
                'atributo_valor_id' => $data['tamanho_id'],
            ];
        }

        $model->atributos()->delete();
        $model->atributos()->createMany($corTamanhoAtributos);

        // Desnecessário ter dois modos de vínculo com atributos, preenchendo para manter compatibilidade
        // com a arquitetura atual

        $produtoCombinadoAtributos = $model->atributos;
        $combinacaoAtributos = [];
        $produtoCombinadoAtributos->loadMissing('atributoValor')
            ->pluck('atributoValor')
            ->sort(function ($a, $b) {
                return $a->id_atributo > $b->id_atributo;
            })
            ->map(function ($atributoValue) use (&$combinacaoAtributos) {
                $combinacaoAtributos[$atributoValue->id_atributo] = $atributoValue->id;
            });

        $this->update($model, [
            'combinacao_atributos' => json_encode($combinacaoAtributos)
        ]);
    }

    /**
     * @param array $idsAndQuantity
     * @return boolean
     */
    public function hasStock(array $idsAndQuantity)
    {
        $ids = array_keys($idsAndQuantity);
        $query = $this->prodCombRepository->query();
        $query->whereIn('id', $ids);
        $query->with('produto');
        $products = $this->prodCombRepository->getQuery($query);

        if (count($products) < 1) {
            return false;
        }

        foreach ($products as $product) {
            if (
                $idsAndQuantity[$product->id] > $product->qtd_estoque ||
                $product->status !== ProdutosCombinados::STATUS_ACTIVE ||
                $product->produto->status !== ProdutosCombinados::STATUS_ACTIVE
            ) {
                return false;
            }
        }
        return true;
    }

    /**
     * @param array $ids
     * @return Collection
     */
    public function whereIds(array $ids): Collection
    {
        $query = $this->query();
        $query->whereIn('id',$ids);
        return $this->getQuery($query);
    }
}
