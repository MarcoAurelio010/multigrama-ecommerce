<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ClienteRepository extends RepositoryAbstract
{
    /**
     * ClienteRepository constructor
     * @param User $cliente
     */
    public function __construct(User $cliente)
    {
        parent::__construct($cliente);
    }

    /**
     * @return Collection
     */
    public function all(): Collection
    {
        return $this->query()->get();
    }

    /**
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function paginate($perPage): LengthAwarePaginator
    {
        return $this->query()->with('pedidos')->paginate($perPage);
    }

    /**
     * @param string $field
     * @param string|int $value
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function search(string $field, $value, int $perPage): LengthAwarePaginator
    {
        return $this->query()->where($field, $value)->paginate($perPage);
    }

    /**
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function getQuery(Builder $queryBuilder)
    {
        return $queryBuilder->query()->get();
    }

    /**
     * @return Builder $queryBuilder
     */
    public function query()
    {
        return $this->model->query()
            ->where('tipo', User::TIPO_CLIENTE);
    }
}
