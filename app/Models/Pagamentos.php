<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pagamentos extends Model
{
    use HasFactory;

    const STATUS_PENDING = 1;
    const STATUS_PAID = 2;
    const STATUS_CANCELED = 3;
    const METHOD_BANK_SLIP = 'bank-slip';
    const METHOD_CREDIT_CARD = 'credit-card';

    protected $table = 'pagamentos';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'id_pedido',
        'valor',
        'metodo_pagamento',
        'id_transacao',
        'status',
        'ultimos_digitos',
        'parcelas',
        'bandeira',
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedidos::class, 'id', 'id_pedido');
    }
}
