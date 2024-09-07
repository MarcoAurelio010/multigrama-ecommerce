<div>
    <span class="loading_class" wire:loading.delay.longest>
        <i class="las la-spinner la-5x la-spin"></i>
    </span>
    <form action="" class="create-product">
        @csrf

        <header class="admin__header">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="admin__header__block">
                        <a href="{{ route('admin.products.index') }}" class="btn__admin__return" title="Voltar">
                            <img src="{{ asset('img/default-assets/banner_setaesq_icn.svg') }}"
                                alt="Seta apontando para esquerda" />
                            <h1 class="admin__header__title">{{ $produto->id ? 'Editar' : 'Criar' }} Produto</h1>
                        </a>
                    </div>
                    <div class="d-flex aling-items-center" for="productStatus">
                        <label class="switch mr-5">
                            <input wire:model="produto.status" name="productStatus" type="checkbox">
                            <span class="slider round"></span>
                            Produto ativo
                        </label>
                        <button type="button" title="Salvar" wire:click="save">
                            <img src="{{ asset('img/default-assets/disket_banner_icn.svg') }}" alt="Disquete" />
                        </button>
                        <button class="ml-2" type="button" title="Deletar" wire:click="delete">
                            <img src="{{ asset('img/default-assets/lixeira_icn.svg') }}" alt="Lixeira" />
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <div class="container">
            <div class="row">
                @error('remove')
                    <div class="col-md-12">
                        <span class="error">{{ $message }}</span>
                    </div>
                @enderror
                @error('produtosCombinados')
                    <span class="error">{{ $message }}</span>
                @enderror
                <div class="col-md-8 add-product">
                    <div style="--swiper-navigation-color: #fff; --swiper-pagination-color: #fff;"
                        class="swiper swiper-product file-upload-16-9">
                        <div class="swiper-wrapper drag-image">
                            @if ($produto->id)
                                @foreach ($imagens as $imagem)
                                    <div class="swiper-slide" wire:key="imagem_{{ $imagem['id'] }}">
                                        <div class="img-preview">
                                            <img src="{{ asset($produto::DIR_UPLOADS_IMAGES . '/' . $imagem['source']) }}"
                                                alt="{{ $produto->nome }}" />
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                            @foreach ($tempPhotos as $imagem)
                                <div class="swiper-slide" wire:key="imagem_{{ $imagem->getFilename() }}">
                                    <div class="img-preview">
                                        <img src="{{ $imagem->temporaryUrl() }}" alt="{{ $produto->nome }}" />
                                    </div>
                                </div>
                            @endforeach
                            @if (count($imagens) === 0 && count($tempPhotos) === 0)
                                <div class="swiper-slide">
                                    <div class="img-preview">
                                        Arraste ou clique nos campos abaixo para inserir um arquivo
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>

                    <small>*Tamanho das imagens: 1000x1000px em .jpg ou .png</small>

                    <div thumbsSlider="" class="swiper swiper-thumb">
                        <div class="swiper-wrapper">
                            @if ($produto->id)
                                @foreach ($imagens as $imagem)
                                    <div class="swiper-slide" wire:key="imagem_thumb_{{ $imagem['id'] }}">
                                        <img src="{{ asset($produto::DIR_UPLOADS_IMAGES . '/' . $imagem['source']) }}"
                                            alt="Miniatura" />
                                        <a wire:click="removeImage('imagens', '{{ $imagem['id'] }}')"
                                            class="del-image">
                                            <img src="{{ asset('img/default-assets/lixeira_icn.svg') }}"
                                                alt="Lixeira">
                                        </a>
                                    </div>
                                @endforeach
                            @endif
                            @if (count($tempPhotos) > 0)
                                @foreach ($tempPhotos as $imagem)
                                    <div class="swiper-slide" wire:key="imagem_{{ $imagem->getFilename() }}">
                                        <img src="{{ $imagem->temporaryUrl() }}" alt="{{ $produto->nome }}" />
                                        <a wire:click="removeTempPhoto('{{ $imagem->getFileName() }}')"
                                            class="del-image">
                                            <img src="{{ asset('img/default-assets/lixeira_icn.svg') }}"
                                                alt="Lixeira">
                                        </a>
                                    </div>
                                @endforeach
                            @endif
                            <div class="swiper-slide" wire:key="imagem_add">
                                <input wire:model="tempPhoto" type='file' class="choose-file"
                                    name="imagem-produto-1" />
                                <label for="imagem-produto-1" class="choose-file-label">
                                    <i class="las la-upload"></i>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 create-product__inputs">
                    <label for="nome-produto" class="d-flex flex-column">
                        <p class="block-title">Nome do produto<span>*</span></p>
                        <input wire:model="produto.nome" name="nome-produto" id="nome-produto" type="text"
                            class="form-control my-2" />
                        <small class="text-right"><strong>50</strong> Caracteres</small>
                        @error('produto.nome')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </label>

                    <label for="descricao-produto" class="d-flex flex-column mt-3">
                        <p class="block-title">Descrição Curta<span>*</span></p>
                        <textarea wire:model="produto.detalhes" name="descricao-produto" id="descricao-produto" type="text"
                            class="form-control my-2"></textarea>
                        <small class="text-right"><strong>200</strong> Caracteres</small>
                        @error('produto.detalhes')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </label>

                    <label for="valor-produto" class="d-flex flex-column mt-3">
                        <p class="block-title">Valor unitário<span>*</span></p>
                        <div class="input-group my-2 flex-nowrap">
                            <div class="input-group-prepend">
                                <div class="input-group-text">R$</div>
                            </div>
                            <div class="unidade-wrapper">
                                <input wire:model="produto.preco" name="valor-produto" id="valor-produto"
                                    class="form-control money px-1 text-center" type="text" />
                                <span class="unidade-separator">/</span>
                                <input wire:model="produto.unidade_de_medida" name="unidade_de_medida" id="unidade_de_medida"
                                class="form-control unidade-de-medida px-1 text-center" type="text" />
                            </div>
                        </div>
                        @error('produto.preco')
                            <span class="error">{{ $message }}</span>
                        @enderror
                        {{-- <strong class="text-uppercase product-value__price">
                                10x {{ formatPrice(parseNumber($produto->preco) / 10) }} sem juros
                            </strong> --}}
                    </label>

                    {{-- <div class="d-flex flex-column">
                            <label class="switch product-variant-switcher mt-4">
                                <input wire:model="produto.tem_atributos" {{ $produto->id ? 'disabled="true"' : '' }} name="productStatus" type="checkbox">
                                <span class="slider round"></span>
                                Produto com atributos
                                @error('produto.tem_atributos') <span class="error">{{ $message }}</span> @enderror
                            </label>
                            <small>Um produto com atributos tem variações de tamanho e cor, por exemplo. Se não for o caso, seu produto deve ser cadastrado sem atributos.</small>
                        </div> --}}

                    <label for="sku-produto" class="d-flex flex-column mt-4">
                        <p class="block-title">SKU<span>*</span></p>
                        <input wire:model="produto.sku" name="sku-produto" id="sku-produto" type="text"
                            class="form-control my-2" placeholder="Digite o SKU único para o produto..." />
                        @error('produto.sku')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </label>

                    {{-- @if (!$produto->tem_atributos)
                        <label for="estoque-produto" class="d-flex flex-column mt-4">
                            <p class="block-title">Estoque</p>
                            @if (isset($produtosCombinados[0]))
                                <input wire:model="produtosCombinados.0.qtd_estoque" name="estoque-produto"
                                    id="estoque-produto"
                                    class="form-control @error('produto.qtd_estoque') is-invalid @enderror my-2"
                                    type="number" min="0"
                                    style="background-color: {{ $produtosCombinados[0]['qtd_estoque'] > 0 ? '#009555' : '#ff0000' }};" />
                            @else
                                <input wire:model="produto.qtd_estoque" name="estoque-produto" id="estoque-produto"
                                    class="form-control @error('produto.qtd_estoque') is-invalid @enderror my-2"
                                    type="number" min="0"
                                    style="background-color: {{ $produto->qtd_estoque > 0 ? '#009555' : '#ff0000' }};" />
                            @endif
                            @error('produto.qtd_estoque')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </label>
                    @endif --}}
                </div>
            </div>

            <div class="row mb-5 mt-5">
                <div class="col-md-6" wire:ignore>
                    <label for="especificacoes-produto" class="d-flex flex-column especificacoes-produto-wrapper">
                        <p class="block-title mb-2">Descrição do produto<span>*</span></p>
                        <textarea name="especificacoes-produto" id="especificacoes-produto" class="form-control"></textarea>
                    </label>
                    @error('produto.especificacao')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-6">
                    {{-- <p>Opções de frete</p>
                        <strong class="d-block mt-3 mb-2">Correios</strong>
                        <div class="row create-product__sending d-flex justify-content-between">
                            <label for="peso-produto" class="col-md-3">
                                <p>Peso</p>
                                <div class="input-group flex-nowrap my-1">
                                    <input wire:model="produto.peso" name="peso-produto" id="peso-produto"
                                        class="form-control text-right px-1 text-right" type="text" />
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">Kg</div>
                                    </div>
                                </div>
                                @error('produto.peso') <span class="error">{{ $message }}</span> @enderror
                            </label>
                            <label for="altura-produto" class="col-md-3">
                                <p>Altura (cm)</p>
                                <input wire:model="produto.altura" name="altura-produto" id="altura-produto" class="form-control my-1 text-right"
                                    type="text" />
                                @error('produto.altura') <span class="error">{{ $message }}</span> @enderror
                            </label>
                            <label for="largura-produto" class="col-md-3">
                                <p>Largura (cm)</p>
                                <input wire:model="produto.largura" name="largura-produto" id="largura-produto" class="form-control my-1 text-right"
                                    type="text" />
                                @error('produto.largura') <span class="error">{{ $message }}</span> @enderror
                            </label>
                            <label for="comprimento-produto" class="col-md-3">
                                <p>Comprimento (cm)</p>
                                <input wire:model="produto.comprimento" name="comprimento-produto" id="comprimento-produto"
                                    class="form-control my-1 text-right" type="text" />
                                @error('produto.comprimento') <span class="error">{{ $message }}</span> @enderror
                            </label>
                        </div> --}}

                    <div class="create-product__categories mt-4">
                        <p class="block-title">Categoria<span>*</span></p>

                        <div class="d-flex flex-column categories__options__list">
                            @foreach ($categorias as $categoria)
                                <label for="category{{ $categoria->id }}" class="categories__options__item">
                                    <input wire:click="toggleCategoria({{ $categoria->id }})"
                                        {{ in_array($categoria->id, $categoriasId) ? 'checked' : '' }} type="checkbox"
                                        id="category{{ $categoria->id }}" value="{{ $categoria->id }}" />
                                    {{ $categoria->nome }}

                                    @foreach ($categoria->sub_categorias as $subcategoria)
                                        <label for="category{{ $categoria->id }}_subcategory{{ $subcategoria->id }}"
                                            class="categories__options__item pl-4">
                                            <input wire:click="toggleCategoria({{ $subcategoria->id }})"
                                                {{ in_array($subcategoria->id, $categoriasId) ? 'checked' : '' }}
                                                type="checkbox"
                                                id="category{{ $categoria->id }}_subcategory{{ $subcategoria->id }}"
                                                value="{{ $subcategoria->id }}" />
                                            {{ $subcategoria->nome }}
                                            <span class="checkmark"></span>
                                        </label>
                                    @endforeach

                                    <span class="checkmark"></span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    @error('categoriasId')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            @if ($produto->tem_atributos)
                <div class="product-variant mb-4 mt-5">
                    <p class="block-title mb-2">
                        Produtos Variáveis
                    </p>
                    @error('remove-combinado')
                        <span class="error">{{ $message }}</span>
                    @enderror
                    <table class="w-100">
                        <tr class="product-variant__header">
                            <th class="text-center">Cor</th>
                            <th class="text-center">Tamanho</th>
                            <th class="text-center">Fotos da variável</th>
                            <th class="text-center">Valor do Produto</th>
                            <th class="text-center">SKU</th>
                            <th class="text-center">Estoque</th>
                            <th class="text-center">Status</th>
                            <th class="text-center"></th>
                        </tr>
                        @foreach ($produtosCombinados as $produtoCombinado)
                            @php
                                $indexProdutoCombinado = $loop->index;
                            @endphp
                            <tr wire:key="linha_{{ $indexProdutoCombinado }}">
                                <td class="color-variable">
                                    <select wire:model="produtosCombinados.{{ $loop->index }}.cor_id"
                                        name="cor-variante" class="form-control text-center">
                                        <option>Selecione</option>
                                        @foreach ($cores as $cor)
                                            <option value="{{ $cor->id }}">{{ $cor->nome }}</option>
                                        @endforeach
                                    </select>
                                    @error('produtosCombinados.' . $loop->index . '.cor_id')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </td>
                                <td>
                                    <select wire:model="produtosCombinados.{{ $loop->index }}.tamanho_id"
                                        name="tamanho-variante" class="form-control text-center">
                                        <option>Selecione</option>
                                        @foreach ($tamanhos as $tamanho)
                                            <option value="{{ $tamanho->id }}">{{ $tamanho->nome }}</option>
                                        @endforeach
                                    </select>
                                    @error('produtosCombinados.' . $loop->index . '.tamanho_id')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </td>
                                <td>
                                    <div class="d-flex add-product">
                                        <div thumbsSlider=""
                                            class="swiper swiper-thumb swiper-thumb{{ $indexProdutoCombinado }}">
                                            <div class="swiper-wrapper">
                                                @if ($produto->id && array_key_exists($indexProdutoCombinado, $imagensProdutos))
                                                    @foreach ($imagensProdutos[$indexProdutoCombinado] as $imagem)
                                                        <div class="swiper-slide"
                                                            wire:key="imagem_combinado_thumb_{{ $imagem['id'] }}">
                                                            <img src="{{ asset($produto::DIR_UPLOADS_IMAGES . '/' . $imagem['source']) }}"
                                                                alt="Miniatura" />
                                                            <a wire:click="removeImage('imagensProdutos', '{{ $imagem['id'] }}')"
                                                                class="del-image">
                                                                <img src="{{ asset('img/default-assets/lixeira_icn.svg') }}"
                                                                    alt="Lixeira">
                                                            </a>
                                                        </div>
                                                    @endforeach
                                                @endif
                                                @if (count($combinadosImagens) > 0 && array_key_exists($indexProdutoCombinado, $combinadosImagens))
                                                    @foreach ($combinadosImagens[$indexProdutoCombinado] as $imagem)
                                                        <div class="swiper-slide"
                                                            wire:key="imagem_temp_combibado_{{ $imagem->getFilename() }}">
                                                            <img src="{{ $imagem->temporaryUrl() }}"
                                                                alt="{{ $produto->nome }}" />
                                                            <a wire:click="removeTempCombinadoImagens('{{ $imagem->getFileName() }}', {{ $indexProdutoCombinado }})"
                                                                class="del-image">
                                                                <img src="{{ asset('img/default-assets/lixeira_icn.svg') }}"
                                                                    alt="Lixeira">
                                                            </a>
                                                        </div>
                                                    @endforeach
                                                @endif
                                                <div class="swiper-slide"
                                                    wire:key="imagem_add_combinado_{{ $indexProdutoCombinado }}">
                                                    <input wire:model="tempCombinadoImagens.{{ $loop->index }}"
                                                        type='file' class="choose-file" name="imagem-produto-1" />
                                                    <label for="imagem-produto-1" class="choose-file-label">
                                                        <i class="las la-upload"></i>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="w-100">
                                        <div class="input-group my-1 flex-nowrap">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">R$</div>
                                            </div>
                                            <input wire:model="produtosCombinados.{{ $loop->index }}.preco"
                                                name="valor-variante" class="form-control money px-1 text-right"
                                                type="text" />
                                        </div>
                                        @error('produtosCombinados.' . $loop->index . '.preco')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </td>
                                <td>
                                    <input wire:model="produtosCombinados.{{ $loop->index }}.sku" type="text"
                                        class="form-control">
                                </td>
                                <td class="estoque">
                                    <input wire:model="produtosCombinados.{{ $loop->index }}.qtd_estoque"
                                        class="form-control text-right" type="number" min="0"
                                        style="background-color: {{ $produtoCombinado['qtd_estoque'] > 0 ? '#009555' : '#ff0000' }};">
                                </td>
                                <td>
                                    <label class="switch">
                                        <input wire:model="produtosCombinados.{{ $loop->index }}.status"
                                            type="checkbox">
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td>
                                    <a wire:click="removeCombinado({{ $loop->index }})">
                                        <img src="{{ asset('img/default-assets/lixeira_icn.svg') }}" alt="Lixeira">
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                    <button wire:click="addCombinado" type="button" class="variables-btn">Adicionar variação <img
                            class="ml-2" src="{{ asset('img/default-assets/add_icn.svg') }}" width="15"
                            alt="Mais"></button>
                </div>
            @endif

            @if ($produto->id)
                <div class="related-products mb-5 mt-5">
                    <p class="block-title">Produtos Relacionados</p>
                    <div class="row mt-2">
                        @foreach ($relacionados as $relacionado)
                            <div class="col-md-3 position-relative mb-4"
                                wire:key="produto_relacionado_{{ $relacionado->id }}_{{ $loop->index }}">
                                <button wire:click="removeRelacionado({{ $relacionado->id }})" type="button"
                                    class="btn__modal-close position-absolute" data-dismiss="modal"
                                    aria-label="Close">
                                    <img src="{{ asset('img/default-assets/times-solid.svg') }}" alt="Fechar menu">
                                </button>
                                <livewire:components.products.home.product-item
                                    key="produto_relacionado_{{ $relacionado->id }}_{{ $loop->index }}_component"
                                    :product="$relacionado->produto" :withoutLink="true" :withoutBag="true" />
                            </div>
                        @endforeach

                        <div class="col-md-3">
                            <a href="" class="add-related-product" data-toggle="modal"
                                data-target="#searchProductModal">+</a>
                        </div>
                    </div>
                </div>

                <div wire:ignore.self class="modal fade" id="searchProductModal" tabindex="-1"
                    aria-labelledby="searchProductModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
                        <div class="modal-content my-5">
                            <div class="modal-header">
                                <div class="modal-input-wrapper">
                                    <input wire:model="search" type="text" class="form-control"
                                        placeholder="Digite o nome ou SKU do produto">
                                    <a href=""><i class="las la-search"></i></a>
                                </div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <i class="las la-times"></i>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        @if (count($produtos) == 0)
                                            <div class="col-md-12 text-center">
                                                Não há produtos para relacionar.
                                            </div>
                                        @endif
                                        @foreach ($produtos as $produtoRelacionar)
                                            <div class="col-md-3 mb-4"
                                                wire:click="addRelacionado({{ $produtoRelacionar->id }})"
                                                wire:key="produto_lista_{{ $produtoRelacionar->id }}_{{ $loop->index }}">
                                                <livewire:components.products.home.product-item
                                                    key="produto_{{ $produtoRelacionar->id }}_lista_{{ $loop->index }}_component"
                                                    :product="$produtoRelacionar" :withoutLink="true" :withoutBag="true" />
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </form>

    <script>
        document.addEventListener('livewire:load', function() {
            var initVal = '<?php echo $produto->especificacao ?? ''; ?>'
            $("#especificacoes-produto")
                .summernote({
                    placeholder: "Título...",
                    tabsize: 1,
                    minHeight: 41,
                    height: 300,
                    dialogsInBody: false,
                    tooltip: false,
                    toolbar: [
                        ["font", ["bold", "italic", "underline"]],
                        ["para", ["ul"]],
                    ],
                    isNotSplitEdgePoint: true,
                });

            $("#especificacoes-produto")
                .summernote('code', initVal);

            $("#especificacoes-produto")
                .on('summernote.blur', function(e) {
                    @this.emit('refreshProdutoEspecificacao', e.target.value);
                });

            window.addEventListener('relacionado-updated', event => {
                $('#searchProductModal').toggleClass('show');
            });

            window.addEventListener('product-image-updated', event => {

                const targetProduct = {
                    loop: false,
                    spaceBetween: 10,
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev",
                    },
                };

                const targetThumbs = {
                    loop: false,
                    slidesPerView: 4,
                    breakpoints: {
                        1280: {
                            slidesPerView: 8,
                        },
                        980: {
                            slidesPerView: 6,
                        },
                        600: {
                            slidesPerView: 4,
                        },
                    },
                };

                const thumbId = event.detail.thumbId || '';
                const index = event.detail.index > 0 ? event.detail.index : null;
                const target = event.detail.target === 'imagens' ? '.swiper-product' :
                    `.swiper-thumbs${thumbId}`;
                const targetOptions = event.detail.target === 'imagens' ? targetProduct : targetThumbs;

                new Swiper(target, targetOptions);
            });

            window.addEventListener('product-loaded', event => {
                // Redraw all swiper thumbs
                new Swiper(`.swiper-thumb`, {
                    loop: false,
                    spaceBetween: 10,
                    slidesPerView: 4,
                    breakpoints: {
                        1280: {
                            slidesPerView: 8,
                        },
                        980: {
                            slidesPerView: 6,
                        },
                        600: {
                            slidesPerView: 4,
                        },
                    },
                });

                new Swiper(`.swiper-product`, {
                    loop: false,
                    spaceBetween: 10,
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev",
                    }
                });
            });
        });
    </script>
</div>
