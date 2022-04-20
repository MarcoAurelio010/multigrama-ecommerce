<div class="order-made">
    <h1>Obrigado!</h1>
    @if ($payment->metodo_pagamento === App\Models\Pagamentos::METHOD_CREDIT_CARD)
        <p>Seu pedido foi realizado com sucesso!</p>
    @else
        <p>Seu pedido foi realizado com sucesso, finalize seu pagamento aqui!</p>
        <a href="{{ $payment->link_pagamento }}">{{ $payment->link_pagamento }}</a>
    @endif
    <a href="{{ route('site.index') }}" class="back-to-home">Voltar para a loja</a>
</div>
