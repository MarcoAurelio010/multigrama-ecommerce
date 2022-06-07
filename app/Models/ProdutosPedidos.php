<?php

namespace App\Models;

use App\Services\ProdutoCombinadoService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProdutosPedidos extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'produtos_pedidos';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'id_pedido',
        'id_produto',
        'produto_combinado_id',
        'quantidade',
    ];

    public function produto()
    {
        return $this->belongsTo(Produtos::class, 'id_produto');
    }

    public function produto_combinado()
    {
        return $this->belongsTo(ProdutosCombinados::class, 'produto_combinado_id');
    }
    
    public function pedido()
    {
        return $this->belongsTo(Pedidos::class,'id_pedido','id');
    }
}
