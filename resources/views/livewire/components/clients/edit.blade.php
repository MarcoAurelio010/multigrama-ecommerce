<form action="">
    <header class="admin__header mb-0">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div class="admin__header__block">
                    <a href="/admin/clientes" class="btn__admin__return" title="Voltar">
                        <img src="{{asset('img/default-assets/banner_setaesq_icn.svg')}}" alt="Seta apontando para esquerda">
                        <h1 class="admin__header__title">
                            Clientes
                        </h1>
                    </a>
                </div>
                <button wire:click="save" type="button" title="Salvar">
                    <img src="{{asset('img/default-assets/disket_banner_icn.svg')}}" alt="Disquete">
                </button>
            </div>
        </div>
    </header>
    
    <div class="container">
        <div class="profile-informations mt-5 mb-5">
            <div class="profile-input-grid">
                <div class="d-flex align-items-center input-2-columns">
                    @if ($cliente->image)
                        <style>
                            .client-profile-image {
                                background-image: url('{{ asset($cliente->image) }}');
                            }
                        </style>
                    @endif
                    <div id="img-preview" class="image-upload-wrap client-profile-image">
                        <input type="file" name="client" id="imageUpload" class="file-upload-input" wire:model="photo" onchange="readBannerImage(this);">
                        <div class="profile-image-switcher">
                            <img src="{{asset('img/default-assets/menu_emailsb_icn.svg')}}" alt="Câmera">
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <img class="ml-3 mr-2" src="{{asset('img/default-assets/menu_clientesb_icn.svg')}}" alt="Cliente">
                        <label class="profile-client-label" for="client">{{ $cliente->nome }}</label>
                    </div>
                </div>
                <div class="input-2-columns d-flex flex-column mt-4">
                    <label for="nome" class="text-uppercase">Nome</label>
                    <input name="nome" wire:model="cliente.nome" type="text" class="form-control">
                </div>
                <div class="input-2-columns d-flex flex-column">
                    <label for="email" class="text-uppercase">E-mail</label>
                    <input name="email" wire:model="cliente.email" type="text" class="form-control">
                </div>
                <div class="d-flex flex-column">
                    <label for="telefone" class="text-uppercase">Telefone</label>
                    <input name="telefone" wire:model="cliente.telefone" type="text" class="form-control phone_with_ddd">
                </div>
                <div class="d-flex flex-column">
                    <label for="nascimento" class="text-uppercase">Data Nascimento</label>
                    <input name="nascimento" wire:model="nascimento" type="text" class="form-control date">
                </div>
                <div class="input-2-columns d-flex flex-column mt-4">
                    <label for="endereco" class="text-uppercase">Endereço de Cobrança</label>
                    <input name="endereco" wire:model="enderecoCobranca.endereco" type="text" class="form-control">
                </div>
                <input type="text" class="form-control" wire:model="enderecoCobranca.numero">
                <input type="text" class="form-control" wire:model="enderecoCobranca.complemento">
                <input type="text" class="form-control" wire:model="enderecoCobranca.bairro">
                <input type="text" class="form-control" wire:model="enderecoCobranca.cidade">
                <input type="text" class="form-control" wire:model="enderecoCobranca.estado">
                <input type="text" class="form-control" wire:model="enderecoCobranca.referencia">
                <div class="input-2-columns d-flex flex-column mt-4">
                    <label for="name" class="text-uppercase">Endereço de Entrega</label>
                    <input type="text" class="form-control" wire:model="enderecoEntrega.endereco">
                </div>
                <input type="text" class="form-control" wire:model="enderecoEntrega.numero">
                <input type="text" class="form-control" wire:model="enderecoEntrega.complemento">
                <input type="text" class="form-control" wire:model="enderecoEntrega.bairro">
                <input type="text" class="form-control" wire:model="enderecoEntrega.cidade">
                <input type="text" class="form-control" wire:model="enderecoEntrega.estado">
                <input type="text" class="form-control" wire:model="enderecoEntrega.referencia">
                <div class="input-2-columns d-flex flex-column mt-4">
                    <label for="name" class="text-uppercase">CPF/CNPJ</label>
                    <input type="text" class="form-control" wire:model="cliente.cpf">
                </div>
            </div>
            <div class="profile-vertical-separator"></div>
            <div class="profile-orders">
                <h2 class="d-flex align-items-center profile-client-label">
                    <img class="mr-2" src="{{asset('img/default-assets/menu_pedidosb_icn.svg')}}" alt="Sacola">
                    Pedidos
                </h2>
                <div class="profile-orders-table-wrapper custom__table__scrollbar">
                    <table class="table profile-orders-table">
                        <thead>
                            <tr>
                                <th class="text-center py-1">Pedido</th>
                                <th class="text-center py-1">Data</th>
                                <th class="text-center py-1">Status</th>
                                <th class="text-center py-1">Valor Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cliente->pedidos as $pedido)
                            <tr>
                                <td class="text-center py-1">#{{ $pedido->id }}</td>
                                <td class="text-center py-1">{{ formatDateWithoutTime($pedido->created_at) }}</td>
                                <td class="text-center py-1">{{ $pedido->statusDescricao() }}</td>
                                <td class="text-center py-1">{{ formatPrice($pedido->preco_total) }}</td>
                            </tr>
                           @endforeach
                           @if($cliente->pedidos->count() === 0)
                            <tr>
                                <td colspan="4" class="text-center py-1">Nenhum pedido no momento.</td>
                            </tr>
                           @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</form>