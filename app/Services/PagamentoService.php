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

    /**
     * @param string $field
     * @param array $values
     * @return Collection
     */
    public function whereIn(string $field,array $values)
    {
        return $this->paymentRepository->whereIn($field, $values);
    }

    /**
     * @param string $field
     * @param array $values
     * @return Collection
     */
    public function createdBetween($start, $end)
    {
        return $this->paymentRepository->whereBetween('created_at', $start, $end);
    }
}
