<?php

namespace App\Services;

use App\Repositories\ClienteRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;

class ClienteService extends AbstractService
{
    /** @var ClienteRepository */
    public $clienteRepository;

    /**
     * AtributoService constructor
     * @param ClienteRepository
     */
    public function __construct(ClienteRepository $clienteRepository)
    {
        $this->clienteRepository = $clienteRepository;
        parent::__construct($clienteRepository);
    }

    /**
     * @param array $data
     * @return Model|array
     */
    public function create(array $data)
    {
        try {
            // TODO: aplicar a validação corretamente de acordo com o fluxo.
            $validator = Validator::make($data, [
                'id_cliente' => 'required|integer',
                'preco_produtos' => 'required',
                'descontos' => 'sometimes|required',
                'preco_total' => 'required',
                'id_endereco_entrega' => 'required|integer',
            ]);

            if ($validator->fails()) {
                throw new InvalidArgumentException($validator->errors()->first());
            }
            return $this->repository->create($data);
        } catch (InvalidArgumentException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * @return Collection
     */
    public function all()
    {
        return $this->clienteRepository->all();
    }

    /**
     * @return LengthAwarePaginator
     */
    public function paginate($perPage = 15)
    {
        return $this->clienteRepository->paginate($perPage);
    }

    /**
     * @param string $field
     * @param string|int $value
     * @param int $perPage
     * @return Collection
     */
    public function search(string $field, $value, $perPage = 15): LengthAwarePaginator
    {
        return $this->clienteRepository->search($field, $value, $perPage);
    }

    /**
     * @return Builder
     */
    public function query(): Builder {
        return $this->clienteRepository->query();
    }
}
