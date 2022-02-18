<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enderecos extends Model
{
    use HasFactory;

    const BILLING_ADDRESS = 'cobranca';
    const DELIVERY_ADDRESS = 'entrega';

    protected $table = 'enderecos';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'id_cliente',
        'identificacao',
        'default',
        'tipo',
        'cep',
        'endereco',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'referencia',
    ];

    public function cliente(){
        return $this->belongsTo(User::class, 'id_cliente');
    }
}
