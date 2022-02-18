<?php

namespace App\Services;

use App\Repositories\PagamentoRepository;

class PagamentoService extends AbstractService
{
    /** @var PagamentoRepository */
    public $paymentRepository;

    /**
     * AtributoService constructor
     * @param PagamentoRepository
     */
    public function __construct(PagamentoRepository $paymentRepository)
    {
        $this->paymentRepository = $paymentRepository;
        parent::__construct($paymentRepository);
    }
}
