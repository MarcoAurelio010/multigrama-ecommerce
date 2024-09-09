<div>
    <span class="loading_class" wire:loading.delay>
        <i class="las la-spinner la-5x la-spin"></i>
    </span>
    <div class="section__header">
        <img src="@if(isset($category) && filled($category->imagem)) {{asset($category::DIR_UPLOADS_IMAGES.'/'.$category->imagem)}} @else {{asset('img/multigrama/banner_apaixonados.jpg')}} @endif" alt="" class="products__section">
        <h1 class="section__title">
            @if(isset($category) && filled($category->nome))
                {{$category->nome}}
            @endif
        </h1>

        <a href="{{route('site.index')}}" class="section__arrow">
            <img src="{{asset('img/default-assets/categoria_setavoltar_icn.svg')}}" alt="Seta apontando para a esquerda">
        </a>
    </div>
    <div class="container">
        <a href="#" class="products__filter ml-3"><i class="las la-sort"></i> Filtrar por</a>
        <div class="products__wrapper container">
            <div class="products-aside__wrapper">
                <div class="products-aside__close"></div>
                <aside class="products-aside__menu">
                    <h2 class="products__order">ordenar:</h2>
                    <div class="order__first-part">
                        <div class="order__input">
                            <input type="radio" id="precoCrescente" name="action" value="precoCrescente" wire:model="ordering">
                            <label for="precoCrescente">Preço Crescente</label>
                        </div>
                        <div class="order__input">
                            <input type="radio" id="precoDecrescente" name="action" value="precoDecrescente" wire:model="ordering">
                            <label for="precoDecrescente">Preço Decrescente</label>
                        </div>
                        <div class="order__input">
                            <input type="radio" id="alphabetical" name="action" value="nome" wire:model="ordering">
                            <label for="alphabetical">A - Z</label>
                        </div>
                        <div class="order__input">
                            <input type="radio" id="relevancia" name="action" value="relevancia" wire:model="ordering">
                            <label for="relevancia">Relevância</label>
                        </div>
                        <hr>
                    </div>
                    @foreach ($attributes as $key => $attribute)
                            <livewire:components.products.products.attr-list :attributeValues="$attribute['values']" :key="'list_attr_'.$key" />
                    @endforeach
                    @if (count($attributes) > 0)
                        <div>
                            <button class="products__clear-filter_btn" wire:click="clearFilters">Limpar filtros</button>
                        </div>
                    @endif
                </aside>
            </div>

            <div class="product__grid row">
                @if(count($products) === 0)
                    <div class="col-md-12">
                        <p class="text-center pt-2">Não encontramos nenhum produto.</p>
                    </div>
                @endif
                @foreach ($products as $product)
                    <div class="col-lg-4 col-md-6 col-6">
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
