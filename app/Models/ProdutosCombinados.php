<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read Collection<Imagens> $imagens
 */
class ProdutosCombinados extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'produtos_combinados';
    CONST STATUS_ACTIVE=1;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'id_produto',
        'nome',
        'preco',
        'detalhes',
        'sku',
        'qtd_estoque',
        'combinacao_atributos',
        'status',
        'google_product_id',
    ];

    public static function updateProdutoCombinado(self $produto = null, $data = [])
    {
        if(!empty($produto)){
            $produto->update($data);
        }
        return $produto;
    }

    public static function createProdutoCombinado($data = [])
    {
        $produtoCombinado = self::create($data);

        if(isset($produtoCombinado->id)){
            Imagens::createImagem($data['source'], null, $produtoCombinado->id);
        }

        return $produtoCombinado;
    }

    public function produto(){
        return $this->belongsTo(Produtos::class, 'id_produto')->with('imagens');
    }

    public function atributos()
    {
        return $this->hasMany(ProdutoCombinadoValor::class, 'produto_combinado_id');
    }

    public function getAtributoByTipo(int $id_atributo): ?AtributosValues {
        return 
            optional(
                $this->atributos()
                    ->with('atributoValor')
                    ->whereHas('atributoValor', function ($query) use ($id_atributo) {
                        $query->where('id_atributo', $id_atributo);
                    })
                    ->first()
            )
            ->atributoValor;
    }

    public function imagens()
    {
        return $this->hasMany(Imagens::class, 'id_produto_combinado', 'id');
    }
}
