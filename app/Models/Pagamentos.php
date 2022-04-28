<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pagamentos extends Model
{
    use HasFactory;

    const STATUS_PENDING = [1, 2, 5];
    const STATUS_PAID = [3, 4];
    const STATUS_CANCELED = [6, 7, 8, 9];
    const METHOD_BANK_SLIP = 'boleto';
    const METHOD_ONLINE_DEBIT = 'eft';
    const METHOD_CREDIT_CARD = 'creditCard';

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
        'link_pagamento',
        'valor_por_parcela',
        'juros',
        'data_ultimo_evento',
    ];

    public function statusDescricao() {
        switch($this->status) {
            case 1: return 'Aguardando pagamento';
            case 2: return 'Em análise';
            case 3: return 'Paga';
            case 4: return 'Disponível';
            case 5: return 'Em disputa';
            case 6: return 'Devolvida';
            case 7: return 'Cancelada';
            case 8: return 'Debitado';
            case 9: return 'Retenção temporária';
            default: return 'Desconhecido';
        }
    }

    public function metodoPagamento()
    {
        switch($this->metodo_pagamento) {
            case self::METHOD_BANK_SLIP: return 'Boleto bancário';
            case self::METHOD_CREDIT_CARD: return 'Cartão de crédito';
            case self::METHOD_ONLINE_DEBIT: return 'Débito online';
            default: return '--';
        }
    }

    public function pedido()
    {
        return $this->belongsTo(Pedidos::class, 'id_pedido', 'id');
    }
}
