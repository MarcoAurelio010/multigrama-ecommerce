<div>
    <li class="menu-bag__item">
        <div class="menu-bag__item__product">
            @if(isset($product['product_combined']['imagens'][0]) && isset($product['product_combined']['imagens'][0]['source']) && !blank($product['product_combined']['imagens'][0]['source']))
                <img class="menu-bag__image" src="{{ asset('img/uploads/products/' . $product['product_combined']['imagens'][0]['source']) }}" alt="Imagem em miniatura do produto">
            @elseif(isset($product['product_combined']['produto']['imagens'][0]) && isset($product['product_combined']['produto']['imagens'][0]['source']) && !blank($product['product_combined']['produto']['imagens'][0]['source']))
                <img class="menu-bag__image" src="{{ asset('img/uploads/products/' . $product['product_combined']['produto']['imagens'][0]['source']) }}" alt="Imagem em miniatura do produto">
            @else
                <img class="menu-bag__image" src="{{ asset('img/uploads/products/produto_placeholder.jpg') }}" alt="Imagem em miniatura do produto">
            @endif
            <div class="menu-bag__description">
                <p>{{$product['product_combined']['produto']['nome']}}</p>
                @foreach ($product['product_combined']['atributos'] as $atributo)
                    <small>
                        @if(
                        !blank($atributo['atributo_valor']) && 
                        !blank($atributo['atributo_valor']['atributo']) && 
                        !blank($atributo['atributo_valor']['atributo']['nome']) && 
                        !blank($atributo['atributo_valor']['nome'])
                        )
                            {{$atributo['atributo_valor']['atributo']['nome'].": ".$atributo['atributo_valor']['nome']}}
                        @endif
                    </small>
                @endforeach
                <strong>{{formatPrice($product['product_combined']['preco'])}}</strong>
            </div>
        </div>
        <div class="item__quantity__wrapper">
            <div class="menu-bag__item__quantity">
                <button class="quantity__action" type="button" wire:click="$emit('changeQuantityProduct',{{json_encode($product['product_combined'])}},-1)">-</button>
                <input class="quantity" min="1" max="{{$product['product_combined']['qtd_estoque']}}" name="quantity" wire:model="product.quantity" type="number">
                <button class="quantity__action" type="button" wire:click="$emit('changeQuantityProduct',{{json_encode($product['product_combined'])}},1)" class="plus">+</button>
            </div>
            <a class="menu-bag__item__delete" wire:click="$emit('deleteProductToConfirm',{{$product['product_combined']['id']}})"><img src="{{asset('img/default-assets/lixeira_icn.svg')}}" alt="Lixeira"></a>
        </div>
    </li>
    <hr class="menu-bag__separator">
</div>