<?php

namespace App\Repositories;

use App\Models\Banner;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class BannerRepository extends RepositoryAbstract
{
    public function __construct(Banner $banner)
    {
        parent::__construct($banner);
    }

    /**
     * @return Collection
     */
    public function all(): Collection
    {
        return $this->orderBy('ordem', 'asc');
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
    public function orderBy(string $field, string $order, $queryBuilder = null, bool $returnBuilder = false)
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
}
