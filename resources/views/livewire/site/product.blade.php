<div>
    <span class="loading_class" wire:loading.delay>
        <i class="las la-spinner la-5x la-spin"></i>
    </span>
    <div>
        <div class="container">
            <div class="product__path">
                @foreach ($product->pathCategories() as $key => $category)
                    <a
                        href="{{ route('site.porcategoria', array_key_first($category)) }}">{{ array_shift($category)->nome }}</a>
                    <span>/</span>
                @endforeach
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="product__photos">
                        <div class="product__carousel product-16-9">
                            <div style="--swiper-navigation-color: #000; --swiper-pagination-color: #fff"
                                class="swiper productSwiper">
                                <div class="swiper-wrapper">
                                    @if (isset($images) && count($images) > 0)
                                        @foreach ($images as $image)
                                            <div class="swiper-slide">
                                                <img src="{{ asset(isset($image->source) && !blank($image->source) ? 'img/uploads/products/' . $image->source : 'img/uploads/products/produto_placeholder.jpg') }}"
                                                    alt="">
                                            </div>
                                        @endforeach
                                    @else
                                        <img src="{{ asset('img/uploads/products/produto_placeholder.jpg') }}"
                                            alt="">
                                    @endif
                                </div>
                                <div class="swiper-button-next"></div>
                                <div class="swiper-button-prev"></div>
                            </div>
                        </div>
                        <div thumbsSlider="" class="swiper productThumbSwiper">
                            <div class="swiper-wrapper">
                                @if (isset($images) && count($images) > 0)
                                    @foreach ($images as $image)
                                        <div class="swiper-slide">
                                            <img src="{{ asset(isset($image->source) && !blank($image->source) ? 'img/uploads/products/' . $image->source : 'img/uploads/products/produto_placeholder.jpg') }}"
                                                alt="Produto">
                                        </div>
                                    @endforeach
                                @else
                                    <div class="swiper-slide">
                                        <img src="{{ asset('img/uploads/products/produto_placeholder.jpg') }}"
                                            alt="Produto">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="product__information">
                        @if ($attrNotSelected || $prodCombNotFound)
                            <div class="product__name">
                                <h1>
                                    {{ $product->nome }}
                                </h1>
                                <p>{{ $product->detalhes }}</p>
                            </div>
                            <div class="product__price product__price__medida">
                                <p>{{ formatPrice($product->preco) }}</p>
                                @if (!empty($product->unidade_de_medida))
                                    <div>/</div>
                                    <p>{{ $product->unidade_de_medida }}</p>
                                @endif
                            </div>
                        @else
                            <div class="product__name">
                                <h1>
                                    {{ $productCombined->nome }}
                                </h1>
                                <p>{{ $productCombined->detalhes }}</p>
                            </div>
                            <div class="product__price product__price__medida">
                                <p>{{ formatPrice($productCombined->preco) }}</p>
                                @if (!empty($product->unidade_de_medida))
                                    <div>/</div>
                                    <p>{{ $product->unidade_de_medida }}</p>
                                @endif
                            </div>
                        @endif
                        {{-- List all attributes for product --}}
                        @foreach ($attributes as $attributeValues)
                            <div class="attribute">
                                <div class="attribute__name">
                                    {{ $attributeValues[0]['atributo']['nome'] }}
                                    <span class="asterisk">*</span>
                                </div>
                                {{-- TODO: Listagem de atributos em formato de select comentado --}}
                                {{-- @if ($attributeValues[0]['atributo']['tipo'] === App\Models\Atributos::TYPE_SELECT)
                                    <livewire:components.products.products.attr-item :attributeValues="$attributeValues" :key="'att_item_'.$attributeValue['id']"/>
                                @else --}}
                                <ul class="attribute__list">
                                    @foreach ($attributeValues as $attributeValue)
                                        @if ($attributeValue['atributo']['tipo'] === App\Models\Atributos::TYPE_SIZE)
                                            <livewire:components.products.attributes.size :attributeValue="$attributeValue"
                                                :key="'size_' . $attributeValue['id']" />
                                        @elseif($attributeValue['atributo']['tipo'] === App\Models\Atributos::TYPE_COLOR)
                                            <livewire:components.products.attributes.color :attributeValue="$attributeValue"
                                                :key="'color_' . $attributeValue['id']" />
                                        @endif
                                    @endforeach
                                </ul>
                                {{-- @endif --}}
                            </div>
                        @endforeach
                        <div>
                            {{-- @if (!$attrNotSelected && !$prodCombNotFound && $productCombined->qtd_estoque > 0)
                                <p class="stock__status positive">Restam apenas
                                    <strong>{{ $productCombined->qtd_estoque }}
                                        no
                                        estoque</strong>
                                </p>
                            @elseif(!$attrNotSelected || (isset($productCombined) && $productCombined->qtd_estoque <= 0))
                                <p class="stock__status negative">Produto fora de estoque</p>
                            @endif --}}
                            <div class="product__quantity">
                                <p>Quantidade:</p>
                                <div class="product__quantity__wrapper">
                                    <button class="quantity__action" type="button"
                                        wire:click="decreaseTheAmount()">-</button>
                                    <input class="quantity" min="1"
                                        max="@if (!$attrNotSelected && !$prodCombNotFound) {{ $productCombined->qtd_estoque }} @else 1 @endif"
                                        name="quantity" wire:model="quantity" type="number" readonly>
                                    <button class="quantity__action" type="button" wire:click="increaseTheAmount()"
                                        class="plus">+</button>
                                </div>
                            </div>
                        </div>
                        @if ($attrNotSelected)
                            <span class="btn btn__buy disabled">Selecione um produto</span>
                        @elseif (!$attrNotSelected && !$prodCombNotFound && $productCombined->qtd_estoque > 0)
                            <a class="btn btn__buy"
                                wire:click="$emit('addProductToCart',{{ $productCombined }},{{ $quantity }})">Adicionar
                                no
                                carrinho</a>
                        @else
                            <span class="btn btn__buy disabled">Adicionar no carrinho</span>
                        @endif
                        <div class="product__share">
                            <p>Compartilhar:</p>
                            <div class="share__list">
                                <a href="{{ 'http://www.facebook.com/share.php?u=' . request()->fullUrl() }}"
                                    class="share__item">
                                    <img src="{{ asset('img/default-assets/produto_face_icn.svg') }}" alt="Facebook">
                                </a>
                                <a href="{{ 'https://web.whatsapp.com:/send?text=' . request()->fullUrl() }}"
                                    target="_blank" class="share__item">
                                    <img src="{{ asset('img/default-assets/produto_whats_icn.svg') }}" alt="Whatsapp">
                                </a>
                                <a href="https://twitter.com/share?ref_src=twsrc%5Etfw" target="_blank"
                                    class="share__item" data-show-count="false">
                                    <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
                                    <img src="{{ asset('img/default-assets/produto_twitter_icn.svg') }}"
                                        alt="Twitter">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="product__especifications">
                <h2>
                    Especificações do produto
                </h2>
                <div class="especifications__text">
                    {!! $product->especificacao !!}
                </div>
            </div>
        </div>

        <div class="products__related">
            <h2 class="title-alternative">
                <div class="title-background">
                    <div class="container">
                        Produtos <span>relacionados</span>
                    </div>
                </div>
            </h2>

            <div class="container">
                <div class="row">
                    @foreach ($relatedProducts as $relatedProduct)
                        @if ($relatedProduct->produto->status === $relatedProduct->produto::STATUS_ACTIVE)
                            <div class="col-lg-3 col-md-6">
                                <livewire:components.products.home.product-item :product="$relatedProduct->produto" :key="$relatedProduct->produto->id" />
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- <hr class="separator"> --}}
</div>
