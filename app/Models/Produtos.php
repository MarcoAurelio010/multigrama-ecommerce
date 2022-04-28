<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $tem_atributos
 * @property-read Collection<Categoria> $categorias
 * @property-read Collection<ProdutosCombinados> $combinados
 * @property-read Collection<ProdutosRelacionados> $relacionados
 * @property-read Collection<Imagens> $imagens
 */
class Produtos extends Model
{
    use HasFactory, SoftDeletes;
    const STATUS_ACTIVE = 1;
    const SORT_BY_RELEVANCE = 'relevancia';
    const SORT_BY_REALEASE = 'created_at';
    const SORT_BY_AZ = 'nome';
    const SORT_BY_PRICE = 'price';
    const DIR_UPLOADS_IMAGES = 'img/uploads/products';

    protected $table = 'produtos';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'nome',
        'preco',
        'relevancia',
        'detalhes',
        'especificacao',
        'sku',
        'qtd_estoque',
        // medidas em cm
        'altura',
        'largura',
        'comprimento',
        // peso em kg
        'peso',
        'tem_atributos',
        'status',
    ];

    public static function createProduto($data = [])
    {
        $produto = Produtos::create($data);

        if(isset($produto->id)){
            Imagens::createImagem($data['source'], $produto->id);
            ProdutosCategorias::createProdutoCategoria($produto->id, $data['id_categoria']);
        }

        if($data['tem_atributos'] && isset($produto->id)){
            $atributo = Atributos::createAtributos($data['atributos']);
            if(!empty($atributo)){
                ProdutosAtributos::create([
                    'id_produto' => $produto->id,
                    'id_atributo' => $atributo->id,
                ]);
            }
        }
        return $produto;
    }

    public static function updateProduto(self $produto = null, $data = [])
    {
        if(!empty($produto)){
            $produto->update($data);
        }
        return $produto;
    }

    public function categorias(){
        return $this->belongsToMany(Categoria::class, 'produtos_categorias', 'id_produto', 'id_categoria');
    }

    public function imagens(){
        return $this->hasMany(Imagens::class, 'id_produto')->whereNull('id_produto_combinado');
    }

    public function atributos(){
        return $this->belongsToMany(Atributos::class, 'produtos_atributos', 'id_produto', 'id_atributo');
    }

    /**
     * @return HasMany
     */
    public function relacionados()
    {
        return $this->hasMany(ProdutosRelacionados::class, 'id_produto')->with('produto');
    }

    public function combinados()
    {
        return $this->hasMany(ProdutosCombinados::class, 'id_produto');
    }

    public function pathCategories()
    {
        $path = [];
        $this->categorias->map(function ($item) use (&$path) {
            $path[] = [$item->id => $item];
            return $path;
        });
        return $path;
    }
}
