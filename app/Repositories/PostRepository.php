<?php

namespace App\Repositories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PostRepository extends RepositoryAbstract
{
    public function __construct(Post $post)
    {
        parent::__construct($post);
    }

    /**
     * @return Collection
     */
    public function all(): Collection
    {
        return $this->orderBy(Post::SORT_BY_RECENT, 'desc');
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
    public function orderBy(string $field, string $order, bool $returnBuilder = false, $queryBuilder = null)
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

    /**
     * @param int $id
     * @param bool $returnBuilder
     * @param Builder|null $queryBuilder
     * @return Collection|Builder
     */
    public function whereIdNot($id, bool $returnBuilder, $queryBuilder)
    {
        if (!blank($queryBuilder)) {
            $queryBuilder->whereKeyNot($id);
        } else {
            $queryBuilder = $this->model->whereKeyNot($id);
        }
        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->getQuery($queryBuilder);
    }

    /**
     * @param int $itemsPerPage
     * @param Builder|null $queryBuilder
     * @return LengthAwarePaginator
     */
    public function paginate($itemsPerPage, $queryBuilder = null)
    {
        if (!blank($queryBuilder)) {
            return $queryBuilder->paginate($itemsPerPage);
        }
        return $this->model->paginate($itemsPerPage);
    }
}
