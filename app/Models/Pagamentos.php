<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pagamentos extends Model
{
    use HasFactory;

    const METHOD_BANK_SLIP = 'boleto';
    const METHOD_ONLINE_DEBIT = 'eft';
    const METHOD_CREDIT_CARD = 'creditCard';

    #Status
    const AGUARDANDO_PAGAMENTO = 1;
    const EM_ANALISE = 2;
    const PAGO = 3;
    const DISPONIVEL = 4;
    const EM_DISPUTA = 5;
    const DEVOLVIDA = 6;
    const CANCELADA = 7;
    const DEBITADO = 8;
    const RETENÇÃO_TEMPORARIA = 9;
    const NEGADO = 10;

    const STATUS_PENDING = [1, 2, 5];
    const STATUS_PAID = [3, 4];
    const STATUS_CANCELED = [6, 7, 8, 9];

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
            case $this::AGUARDANDO_PAGAMENTO:
                return 'Aguardando pagamento';
            case $this::EM_ANALISE:
                return 'Em análise';
            case $this::PAGO:
                return 'Pago';
            case $this::DISPONIVEL:
                return 'Disponível';
            case $this::EM_DISPUTA:
                return 'Em disputa';
            case $this::DEVOLVIDA:
                return 'Devolvida';
            case $this::CANCELADA:
                return 'Cancelada';
            case $this::DEBITADO:
                return 'Debitado';
            case $this::RETENÇÃO_TEMPORARIA:
                return 'Retenção temporária';
            case $this::NEGADO:
                return 'Negado';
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
