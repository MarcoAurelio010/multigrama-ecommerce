<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProdutoCombinadoValor extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'produtos_combinados_valores';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'produto_id',
        'produto_combinado_id',
        'atributo_valor_id',
    ];

    public function atributoValor()
    {
        return $this->belongsTo(AtributosValues::class, 'atributo_valor_id');
    }
}
