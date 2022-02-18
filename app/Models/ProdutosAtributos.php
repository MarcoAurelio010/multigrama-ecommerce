<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdutosAtributos extends Model
{
    use HasFactory;

    protected $table = 'produtos_atributos';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'id_produto',
        'id_atributo',
    ];

    public $timestamps = FALSE;
}
