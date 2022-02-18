<?php

namespace App\Repositories;

use App\Models\Enderecos;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class EnderecoRepository extends RepositoryAbstract
{
    /**
     * EnderecoRepository constructor
     * @param Enderecos $address
     */
    public function __construct(Enderecos $address)
    {
        parent::__construct($address);
    }

    /**
     * @return Builder $queryBuilder
     */
    public function query()
    {
        return $this->model->query();
    }

    /**
     * @return Collection
     */
    public function getQuery($queryBuilder)
    {
        return $queryBuilder->get();
    }

    /**
     * @param Enderecos $address
     * @return Enderecos
     */
    public function save(Enderecos $address)
    {
        $address->save();
        $address->refresh();
        return $address;
    }
}
