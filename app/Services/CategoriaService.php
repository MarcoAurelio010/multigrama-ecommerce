<?php

namespace App\Services;

use App\Models\Categoria;
use App\Repositories\CategoriaRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class CategoriaService extends AbstractService
{
    /** @var CategoriaRepository */
    public $categoryRepository;

    /**
     * CategoriaService constructor
     * @param CategoriaRepository
     */
    public function __construct(CategoriaRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
        parent::__construct($categoryRepository);
    }

    /**
     * @param Builder $queryBuilder
     * @param bool $returnBuilder
     * @return Builder|Collection
     */
    public function whereWithoutSubCategories($queryBuilder = null, bool $returnBuilder = true)
    {
        return $this->categoryRepository->whereWithoutSubCategories($queryBuilder, $returnBuilder);
    }

    /**
     * @param string $field
     * @param string $order
     * @param bool $returnBuilder
     * @param Builder $queryBuilder
     * @return Builder
     */
    public function orderBy(string $field, string $order = 'asc', bool $returnBuilder = false, Builder $queryBuilder = null)
    {
        return $this->categoryRepository->orderBy($field, $order, $returnBuilder, $queryBuilder);
    }

    /**
     * @param int $limit
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function limit(int $limit, $queryBuilder = null)
    {
        return $this->categoryRepository->limit($limit, $queryBuilder);
    }

    /**
     * @param string $field
     * @param string $values
     * @param bool $returnBuilder
     * @param Builder $queryBuilder
     * @return Builder
     */
    public function whereIn(string $field, array $values, bool $orWhereIn, bool $returnBuilder = false, Builder $queryBuilder = null)
    {
        if (blank($queryBuilder)) {
            $queryBuilder = $this->categoryRepository->query();
        }
        if ($orWhereIn) {
            $queryBuilder->orWhereIn($field, $values);
        } else {
            $queryBuilder->whereIn($field, $values);
        }
        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->categoryRepository->getQuery($queryBuilder);
    }

    /**
     * @param string|array $relations
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function withCount($relations, bool $returnBuilder = false, $queryBuilder = null)
    {
        if (blank($queryBuilder)) {
            $queryBuilder = $this->categoryRepository->query();
        }
        $queryBuilder->withCount($relations);
        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->categoryRepository->getQuery($queryBuilder);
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
            $queryBuilder = $this->categoryRepository->query();
        }
        $queryBuilder->where($field, $operator, $value);

        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->categoryRepository->getQuery($queryBuilder);
    }


    /**
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function getQuery(Builder $queryBuilder)
    {
        return $this->categoryRepository->getQuery($queryBuilder);
    }


    /**
     * @param Model|int $model
     */
    public function delete($category)
    {
        if (is_int($category)) {
            $category = $this->find($category);
        }
        if (blank($category)) {
            return null;
        }
        if (filled($category->imagem)) {
            /** @var Categoria $category */
            $path = $category::DIR_UPLOADS_IMAGES . '/' . $category->imagem;
            if (file_exists($path)) {
                unlink($path);
            }
        }
        if (filled($category->imagem_thumb)) {
            /** @var Categoria $category */
            $path = $category::DIR_UPLOADS_IMAGES . '/' . $category->imagem_thumb;
            if (file_exists($path)) {
                unlink($path);
            }
        }
        return parent::delete($category);
    }

    /**
     * @param Model|int $model
     */
    public function update($category, $data)
    {
        if (is_int($category)) {
            $category = $this->find($category);
        }
        if (blank($category)) {
            return null;
        }
        if (isset($data['imagem']) && $data['imagem'] !== null) {
            if (filled($category->imagem)) {
                if($category->imagem !== $data['imagem']){
                    /** @var Categoria $category */
                    $path = $category::DIR_UPLOADS_IMAGES . '/' . $category->imagem;
                    if (file_exists($path)) {
                        unlink($path);
                    }
                }
            }
        }
        if (isset($data['imagem_thumb']) && $data['imagem_thumb'] !== null) {
            if (filled($category->imagem_thumb)) {
                if($category->imagem_thumb !== $data['imagem_thumb']){
                    /** @var Categoria $category */
                    $path = $category::DIR_UPLOADS_IMAGES . '/' . $category->imagem_thumb;
                    if (file_exists($path)) {
                        unlink($path);
                    }
                }
            }
        }

        return parent::update($category, $data);
    }


    /**
     * @return \Illuminate\Database\Eloquent\Collection|static[]
     */
    public function onlyStandaloneCategories()
    {
        $parentIds = \App\Models\Categoria::whereNotNull('parent_id')->pluck('parent_id')->unique();
        $subIds = \App\Models\Categoria::whereIn('parent_id', $parentIds)->pluck('id');

        return \App\Models\Categoria::whereNotIn('id', $parentIds->merge($subIds))->whereNull('parent_id')->get();
    }
}
