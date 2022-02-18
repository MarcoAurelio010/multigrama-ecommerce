<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtributosValues extends Model
{
    use HasFactory;

    const DIR_UPLOADS_IMAGES = 'img/uploads/attributes_values';

    protected $table = 'atributos_values';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'id_atributo',
        'nome',
        'cor_hexa',
        'imagem',
    ];

    public function atributo(){
        return $this->belongsTo(Atributos::class, 'id_atributo');
    }

    public function produtos_combinados_valor()
    {
        return $this->hasMany(ProdutoCombinadoValor::class, 'atributo_valor_id');
    }
}
