<?php

namespace App\Repositories;

use App\Models\Atributos;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class AtributoRepository extends RepositoryAbstract
{
    public function __construct(Atributos $attribute)
    {
        parent::__construct($attribute);
    }

    /**
     * @return Collection
     */
    public function all(): Collection
    {
        return $this->model->all();
    }

    /**
     * @return Collection
     */
    public function allWithValues($combinadosIds = null): Collection
    {
        if (is_null($combinadosIds)) {
            return $this->model->with('values.atributo')->get();
        }

        $atributos = $this->model->with(['values' => function ($query) use ($combinadosIds) {
            $query->select('atributos_values.*')
                ->leftJoin('produtos_combinados_valores as pcv', 'pcv.atributo_valor_id', '=', 'atributos_values.id')
                ->whereIn('pcv.produto_combinado_id', $combinadosIds);
        }, 'values.atributo'])
            ->get();

        return $atributos->map(function ($atributo) {
            $atributo->values = $atributo->values->unique('id');
            return $atributo;
        })->filter(function ($atributo) {
            return $atributo->values->count() > 0;
        });
    }

    /**
     * @return Builder $queryBuilder
     */
    public function query()
    {
        return $this->model->query();
    }

    /**
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function getQuery(Builder $queryBuilder)
    {
        return $queryBuilder->get();
    }
}
