<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Imagens extends Model
{
    use HasFactory;

    protected $table = 'imagens';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'source',
        'id_produto',
        'id_produto_combinado',
    ];

    public static function createImagem($source, $produtoId = null, $produtoCombinadoId = null)
    {
        return Imagens::create([
            'source' => $source,
            'id_produto' => $produtoId,
            'id_produto_combinado' => $produtoCombinadoId,
        ]);
    }
    public function produto(){
        return $this->belongsTo(Produtos::class, 'id_produto');
    }

    public function produtoCombinado(){
        return $this->belongsTo(ProdutosCombinados::class, 'id_produto_combinado');
    }
}
