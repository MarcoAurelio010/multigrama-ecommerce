<div class="product">
    <a class="product__bag" href="{{route('site.product.show',['id' => $product['id']])}}"><img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}"></a>
    <a class="product__link" href="{{route('site.product.show',['id' => $product['id']])}}">
        <figure class="product__item">
            <div class="product__img__wrapper">
                <img class="product__img" src="{{asset(!empty($product['imagens']) && isset($product['imagens'][0]['source']) && !blank($product['imagens'][0]['source']) ? 'img/uploads/products/'.$product['imagens'][0]['source'] : 'img/uploads/products/produto_placeholder.jpg')}}" alt="Imagem do produto">
            </div>
            <figcaption class="product__description">
                <p class="product__description__name">{{$product['nome']}}</p>
                <p>{{formatPrice($product['preco'])}}</p>
                <p><strong>10x {{formatPrice($product['preco']/10)}}</strong> sem juros</p>
            </figcaption>
        </figure>
    </a>
</div>
