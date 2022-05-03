<?php

namespace App\Services;

use App\Repositories\AtributoRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;

class AtributoService extends AbstractService
{
    /** @var AtributoRepository */
    public $attributeRepository;

    /**
     * AtributoService constructor
     * @param AtributoRepository
     */
    public function __construct(AtributoRepository $attributeRepository)
    {
        $this->attributeRepository = $attributeRepository;
        parent::__construct($attributeRepository);
    }

    /**
     * @param array $data
     * @return Model|array
     */
    public function create(array $data)
    {
        try {
            $validator = Validator::make($data, [
                'nome' => 'required',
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
        return $this->attributeRepository->all();
    }

    /**
     * @return Collection
     */
    public function allWithValues($combinadosIds = null)
    {
        return $this->attributeRepository->allWithValues($combinadosIds);
    }
}
