<?php

namespace App\Services;

use App\Models\Enderecos;
use App\Repositories\EnderecoRepository;
use Illuminate\Database\Eloquent\Collection;

class EnderecoService extends AbstractService
{
    /** @var EnderecoRepository */
    public $addressRepository;

    /**
     * EnderecoService constructor
     * @param EnderecoRepository
     */
    public function __construct(EnderecoRepository $addressRepository)
    {
        $this->addressRepository = $addressRepository;
        parent::__construct($addressRepository);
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
            $queryBuilder = $this->addressRepository->query();
        }
        $queryBuilder->where($field, $operator, $value);

        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->addressRepository->getQuery($queryBuilder);
    }

    /**
     * @return Enderecos
     */
    public function new()
    {
        return new $this->addressRepository->model;
    }

    /**
     * @param Enderecos $address
     * @return Enderecos
     */
    public function save(Enderecos $address)
    {
        $address->cep = preg_replace("/[^0-9]/", "", $address->cep);
        return $this->addressRepository->save($address);
    }
}
