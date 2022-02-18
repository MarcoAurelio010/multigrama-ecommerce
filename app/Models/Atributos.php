<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Atributos extends Model
{
    use HasFactory;

    const TYPE_COLOR = 1;
    const TYPE_SIZE = 2;
    const TYPE_SELECT = 3;

    protected $table = 'atributos';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'nome'
    ];

    public static function createAtributos($atributos = [])
    {
        if(!empty($atributos['nome'])){
            $atributo = self::create([
                'nome' => $atributos['nome']
            ]);
            if(!empty($atributos['imagem']) && isset($atributo->id)){
                AtributosValues::create([
                    'id_atributo' => $atributo->id,
                    'nome' => $atributos['nome'],
                    'imagem' => $atributos['imagem'],
                ]);
            }
            return $atributo;
        }
        return null;
    }

    public function values(){
        return $this->hasMany(AtributosValues::class, 'id_atributo');
    }

    public function produtos(){
        return $this->belongsToMany(Produtos::class, 'produtos_atributos', 'id_atributo', 'id_produto');
    }
}
