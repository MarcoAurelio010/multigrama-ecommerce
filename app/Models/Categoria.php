<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    const DIR_UPLOADS_IMAGES = 'img/uploads/categories';

    protected $table = 'categoria';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'nome',
        'imagem',
        'imagem_thumb',
        'parent_id',
        'google_category_id',
        'ordem',
    ];

    public function sub_categorias()
    {
        return $this->hasMany(Categoria::class, 'parent_id', 'id');
    }

    public function produtos()
    {
        return $this->belongsToMany(Produtos::class, 'produtos_categorias', 'id_categoria', 'id_produto');
    }
}
