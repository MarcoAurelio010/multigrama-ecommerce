<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdutosCategorias extends Model
{
    use HasFactory;

    protected $table = 'produtos_categorias';

    protected $fillable = [
        'id_produto',
        'id_categoria',
    ];

    public $timestamps = FALSE;

    public static function createProdutoCategoria($produtoId, $categoriaId)
    {
        return self::create([
            'id_produto' => $produtoId,
            'id_categoria' => $categoriaId,
        ]);
    }
}
