<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    const SORT_BY_RECENT = 'created_at';
    const DIR_UPLOADS_IMAGES = 'img/uploads/posts';

    protected $table = 'posts';

    protected $fillable = [
        'titulo',
        'resumo',
        'conteudo',
        'imagem',
    ];
}
