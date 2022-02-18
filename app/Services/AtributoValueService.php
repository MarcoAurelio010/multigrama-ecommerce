<?php

namespace App\Services;

use App\Models\Atributos;
use App\Repositories\AtributoValueRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class AtributoValueService extends AbstractService
{
    /** @var AtributoValueRepository */
    public $attributeValueRepository;

    /**
     * AtributoValueService constructor
     * @param AtributoValueRepository
     */
    public function __construct(AtributoValueRepository $attributeValueRepository)
    {
        $this->attributeValueRepository = $attributeValueRepository;
        parent::__construct($attributeValueRepository);
    }

    /**
     * @return Collection
     */
    public function all()
    {
        return $this->attributeValueRepository->all();
    }

    /**
     * @param string $field
     * @param string $values
     * @param bool $returnBuilder
     * @param Builder $queryBuilder
     * @return Builder
     */
    public function whereIn(string $field, array $values, bool $returnBuilder = false, Builder $queryBuilder = null)
    {
        if (blank($queryBuilder)) {
            $queryBuilder = $this->attributeValueRepository->query();
        }
        $queryBuilder->whereIn($field, $values);
        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->attributeValueRepository->getQuery($queryBuilder);
    }

    /**
     * @param string|array $relations
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function withCount($relations, bool $returnBuilder = false, $queryBuilder = null)
    {
        if (blank($queryBuilder)) {
            $queryBuilder = $this->attributeValueRepository->query();
        }
        $queryBuilder->withCount($relations);
        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->attributeValueRepository->getQuery($queryBuilder);
    }

    public function byTamanhos() {
        return $this->attributeValueRepository->query()
            ->where('id_atributo', Atributos::TYPE_SIZE)
            ->get();
    }

    public function byCores() {
        return $this->attributeValueRepository->query()
            ->where('id_atributo', Atributos::TYPE_COLOR)
            ->get();
    }
}
