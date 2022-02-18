<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    const DIR_UPLOADS_IMAGES = 'img/uploads/banners';

    protected $table = 'banners';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'modelo',
        'texto',
        'sub_texto',
        'botao',
        'texto_botao',
        'link_botao',
        'imagem',
        'ordem',
    ];
}
