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
}
