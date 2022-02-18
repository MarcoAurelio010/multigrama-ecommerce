<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedidos extends Model
{
    use HasFactory;

    const STATUS_OPEN_ORDERS = [1, 2];
    const STATUS_ORDER_MADE = 1;
    const STATUS_PAID_ORDER = 2;
    const STATUS_ORDER_SENT = 3;
    const STATUS_CANCELED = 4;

    protected $table = 'pedidos';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'id_cliente',
        'preco_produtos',
        'opcao_frete',
        'preco_frete',
        'descontos',
        'preco_total',
        //previsão de entrega em dias
        'previsao_entrega',
        'id_endereco_entrega',
        'endereco_cobranca_id',
        'status',
        'endereco_cobranca_id',
        'enviado_em',
        'pago_em',
    ];

    public function statusDescricao() {
        switch($this->status) {
            case 1: return 'Criado';
            case 2: return 'Pago';
            case 3: return 'Enviado';
            case 4: return 'Cancelado';
            default: return '';
        }
    }

    public function cliente()
    {
        return $this->belongsTo(User::class, 'id_cliente');
    }

    public function endereco_entrega()
    {
        return $this->hasOne(Enderecos::class, 'id', 'id_endereco_entrega');
    }

    public function endereco_cobranca()
    {
        return $this->hasOne(Enderecos::class, 'id', 'endereco_cobranca_id');
    }

    public function pagamento()
    {
        return $this->hasOne(Pagamentos::class, 'id_pedido', 'id');
    }

    public function pedido_produtos()
    {
        return $this->hasMany(ProdutosPedidos::class, 'id_pedido', 'id');
    }
}
