<?php

namespace App\Repositories;

use App\Models\Produtos;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ProdutoRepository extends RepositoryAbstract
{
    public function __construct(Produtos $product)
    {
        parent::__construct($product);
    }

    /**
     * @param array $data
     * @return Model
     */
    public function createProduto(array $data): Model
    {
        return $this->model->create($data);
    }

    /**
     * @return Collection
     */
    public function all(): Collection
    {
        return $this->model->get();
    }

    /**
     * @param Builder $queryBuilder
     * @return Builder $queryBuilder
     */
    public function checkStatus(Builder $queryBuilder = null): Builder
    {
        if (blank($queryBuilder)) {
            return $this->model->where('status', '=', Produtos::STATUS_ACTIVE);
        }
        return $queryBuilder->where('status', '=', Produtos::STATUS_ACTIVE);
    }

    /**
     * @return Builder $queryBuilder
     */
    public function whereCategory($categoriaId=null, $queryBuilder = null): Builder
    {
        if (!empty($categoriaId)) {
            if(empty($queryBuilder)) {
                $queryBuilder = $this->model->whereHas('categorias', function($q) use ($categoriaId){
                    $q->where('id_categoria','=',$categoriaId);
                });
                return $queryBuilder;
            }else{
                 return $queryBuilder->whereHas('categorias', function($q) use ($categoriaId){
                    $q->where('id_categoria','=',$categoriaId);
                });
            }
        }
        return $queryBuilder;
    }

    /**
     * @return Builder $queryBuilder
     */
    public function query()
    {
        return $this->model->where('status', '=', $this->model::STATUS_ACTIVE)->with('categorias');
    }

    /**
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function getQuery(Builder $queryBuilder)
    {
        $queryBuilder = $this->checkStatus($queryBuilder);
        return $queryBuilder->get();
    }

    /**
     * @param string $field
     * @param string $order
     * @param bool $returnBuilder
     * @param Builder|null $queryBuilder
     * @return Collection|Builder
     */
    public function orderBy(string $field, string $order, bool $returnBuilder, $queryBuilder = null)
    {
        if ($queryBuilder) {
            $queryBuilder->orderBy($field, $order);
        } else {
            $queryBuilder = $this->query()->orderBy($field, $order);
        }

        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->getQuery($queryBuilder);
    }

    /**
     * @param Builder|null
     * @param bool $returnBuilder
     * @return Builder|Collection
     */
    public function withImagesProduct($queryBuilder = null, bool $returnBuilder)
    {
        if (blank($queryBuilder)) {
            $queryBuilder = $this->model->with(["imagens" => function ($q) {
                $q->where('id_produto_combinado', '=', null);
            }]);
        } else {
            $queryBuilder->with(["imagens" => function ($q) {
                $q->where('id_produto_combinado', '=', null);
            }]);
        }

        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->getQuery($queryBuilder);
    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function findWithRelations(int $id)
    {
        try {
            return $this->model->with(['imagens' => function ($query) {
                $query->where('id_produto_combinado', '=', null);
            }, 'combinados.imagens', 'combinados.produto', 'relacionados', 'combinados.atributos.atributoValor.atributo'])->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            return null;
        }
    }

    /**
     * @param int $limit
     * @param Builder|null $queryBuilder
     * @param bool $returnBuilder
     * @return Collection|Builder
     */
    public function limit(int $limit, bool $returnBuilder, $queryBuilder)
    {
        if (!blank($queryBuilder)) {
            $queryBuilder->take($limit);
        } else {
            $queryBuilder = $this->model->take($limit);
        }
        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->getQuery($queryBuilder);
    }
}
