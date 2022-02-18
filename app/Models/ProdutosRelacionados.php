<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdutosRelacionados extends Model
{
    use HasFactory;

    protected $table = 'produtos_relacionados';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'id_produto',
        'id_produto_relacionado',
    ];

    public function produto()
    {
        return $this->hasOne(Produtos::class, 'id', 'id_produto_relacionado');
    }
}
