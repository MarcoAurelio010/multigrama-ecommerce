<?php

namespace App\Repositories;

use App\Models\Pagamentos;

class PagamentoRepository extends RepositoryAbstract
{
    /**
     * PagamentoRepository constructor
     * @param Pagamentos $payment
     */
    public function __construct(Pagamentos $payment)
    {
        parent::__construct($payment);
    }

    /**
     * @param string $field
     * @param array $values
     * @return Collection
     */
    public function whereIn(string $field, array $values)
    {
        return $this->model->whereIn($field,$values)->get();
    }

    public function whereBetween(string $field, $start, $end)
    {
        return $this->model->whereBetween($field, [$start, $end])->get();
    }
}
