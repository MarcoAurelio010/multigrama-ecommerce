<div>
    <div class="section__header">
        <img src="@if(isset($category) && filled($category->imagem)) {{asset($category::DIR_UPLOADS_IMAGES.'/'.$category->imagem)}} @else {{asset('img/uploads/categories/placeholder_banner_category.jpg')}} @endif" alt="" class="products__section">
        <h1 class="section__title">
            @if(isset($category) && filled($category->nome))
                {{$category->nome}}
            @endif
        </h1>

        <a href="{{route('site.index')}}" class="section__arrow">
            <img src="{{asset('img/default-assets/categoria_setavoltar_icn.svg')}}" alt="Seta apontando para a esquerda">
        </a>
    </div>
    <a href="#" class="products__filter">Filtrar</a>

    <div class="container">
        <div class="products__wrapper container">
            <div class="products-aside__wrapper">
                <div class="products-aside__close"></div>
                <aside class="products-aside__menu">
                    <h2 class="products__order">ordenar:</h2>
                    <div class="order__first-part">
                        <div class="order__input">
                            <input type="radio" id="price" name="action" value="price" wire:model="ordering">
                            <label class="input__price" for="price">
                                Preço
                                <div class="input__data">
                                    <div class="input__min__max">
                                        <div>R$
                                            <span>99</span>
                                        </div>
                                        <div>R$
                                            <span>999</span>
                                        </div>
                                    </div>
                                    <input name="price" type="range" id="inputRange">
                                </div>
                            </label>
                        </div>
                        <div class="order__input">
                            <input type="radio" id="relevance" name="action" value="relevance" wire:model="ordering">
                            <label for="relevance">Relevância</label><br><br>
                        </div>
                        <div class="order__input">
                            <input type="radio" id="alphabetical" name="action" value="nome" wire:model="ordering">
                            <label for="alphabetical">A - Z</label><br><br>
                        </div>
                        <hr>
                    </div>
                    @foreach ($attributes as $key => $attribute)
                            <livewire:components.products.products.attr-list :attributeValues="$attribute['values']" :key="'list_attr_'.$key" />
                    @endforeach
                </aside>
            </div>

            <div class="product__grid row">
                @if(count($products) === 0)
                    <div class="col-md-12">
                        <p class="text-center pt-2">Não encontramos nenhum produto.</p>
                    </div>
                @endif
                @foreach ($products as $product)
                    <div class="col-lg-4 col-md-6">
                        <livewire:components.products.home.product-item :product="$product" :key="'show_product_'.$product['id']" />
                    </div>
                @endforeach
            </div>
        </div>

        <div class="product__pagination">
            {{$products->links()}}
        </div>
    </div>

    <hr class="separator">
</div>
