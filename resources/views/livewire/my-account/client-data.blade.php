<section>
    <span class="loading_class" wire:loading.delay>
        <i class="las la-spinner la-5x la-spin"></i>
    </span>
    <div class="myaccount-main-section">
        <div class="orders-options">
            <div class="options-container">
                <div class="options-title">
                    <h1>Minha Conta</h1>
                </div>
            </div>
            <div class="options-buttons">
                <div class="buttons-orders active">
                    <a href="{{ route('profile.data') }}">
                        <i class="las la-user mr-3"></i>
                        Meus Dados
                    </a>
                </div>
                <div class="buttons-orders">
                    <a href="{{ route('profile.orders') }}">
                        <i class="las la-shopping-bag mr-3"></i>
                        Pedidos
                    </a>
                </div>
            </div>
        </div>
        @php
            $estados = ['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'];
        @endphp
        <div class="orders-container">
            @if(request()->session()->has('success'))
                <div class="alert alert-success">{{ request()->session()->get('success') }}</div>
            @endif
            @if(request()->session()->has('fail'))
                <div class="alert alert-danger">{{ request()->session()->get('fail') }}</div>
            @endif
            <div class="client-avatar">
                <div class="drag-image">
                    @if ($photo)
                        <img src="{{ $photo->temporaryUrl() }}">
                    @elseif(filled($this->client->imagem))
                        <img src="{{ asset('img/uploads/profile/' . $client->imagem) }}" alt="Sua foto de perfil">
                    @else
                        <img src="{{ asset('img/uploads/profile/profile_placeholder.jpg') }}" alt="Ícone para aleração de foto de perfil">
                    @endif
                    <input type='file' name="imagem" wire:model="photo" class="drag-image-input" />
                </div>
            </div>
            {{-- INÍCIO FORMULÁRIO DE DADOS PESSOAIS DO CLIENTE --}}
            <div class="client-data">
                <div class="client-data-1st-line">
                    <div>
                        <label for="client-name">Nome</label>
                        <input class="form-control" type="text" id="client-name" name="client-name"
                            wire:model="client.nome" required>
                    </div>
                    <div>
                        <label for="client-email">E-mail</label>
                        <input class="form-control" type="email" id="client-email" name="client-email"
                            placeholder="exemplo@vibryt.com" wire:model="client.email" required>
                    </div>
                    <div class="client-dual-field">
                        <div style="width:100%">
                            <label for="client-phone">Telefone</label>
                            <input class="phone_with_ddd form-control" type="text" id="client-phone" name="client-phone"
                                placeholder="Telefone..." wire:model="client.telefone">
                        </div>
                        <div style="width:100%">
                            <label for="client-birthday">Data Nascimento</label>
                            <input class="form-control" type="date" id="client-birthday" name="client-birthday"
                                wire:model="client.nascimento">
                        </div>
                    </div>
                    <div>
                        <label for="client-document">Cpf</label>
                        <input class="form-control" type="text" id="client-document" name="client-document"
                            wire:model="client.cpf">
                    </div>
                </div>
                <div class="client-data-2nd-line">
                    <div>
                        <label for="client-billing-zipcode">Endereço de Cobrança</label>
                        <div class="client-dual-field">
                            <div>
                                <input class="cep form-control" type="text" id="client-billing-zipcode"
                                    name="client-billing-zipcode" placeholder="CEP" wire:keyup="verificaCep($event.target.value, 1)"
                                    wire:model="enderecoCobranca.cep">
                            </div>
                            <div class="client-dual-field-controller">
                                <input class="form-control" type="text" id="client-billing-street"
                                    name="client-billing-street" placeholder="Rua"
                                    wire:model="enderecoCobranca.endereco">
                            </div>
                            <div class="client-dual-field-controller">
                                <input class="form-control" type="text" id="client-billing-street"
                                    name="client-billing-number" placeholder="Número"
                                    wire:model="enderecoCobranca.numero">
                            </div>
                        </div>
                    </div>
                    <div class="client-dual-field">
                        <div class="client-address-margin">
                            <input class="form-control" type="text" id="client-billing-complement"
                                name="client-billing-complement" placeholder="Complemento"
                                wire:model="enderecoCobranca.complemento">
                        </div>
                        <div class="client-address-margin">
                            <input class="form-control" type="text" id="client-billing-district"
                                name="client-billing-district" placeholder="Bairro" wire:model="enderecoCobranca.bairro">
                        </div>
                    </div>
                    <div class="client-dual-field">
                        <div class="client-address-margin">
                            <input class="form-control" type="text" id="client-billing-city"
                                name="client-billing-city" placeholder="Cidade" wire:model="enderecoCobranca.cidade">
                        </div>
                        <div class="client-address-margin">
                            <select name="estado" id="estado" class="form-control" wire:model="enderecoCobranca.estado">
                                @foreach($estados as $est)
                                    <option value="{{$est}}">{{$est}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="client-delivery-street" style="margin-top:40px">Endereço de Entrega</label>
                        <div class="client-dual-field">
                            <div>
                                <input class="cep form-control" type="text" id="client-delivery-zipcode"
                                    name="client-delivery-zipcode" placeholder="CEP" wire:keyup="verificaCep($event.target.value, 2)"
                                    wire:model="enderecoEntrega.cep">
                            </div>
                            <div class="client-dual-field-controller">
                                <input class="form-control" type="text" id="client-delivery-street"
                                    name="client-delivery-street" placeholder="Rua"
                                    wire:model="enderecoEntrega.endereco">
                            </div>
                            <div class="client-dual-field-controller">
                                <input class="form-control" type="text" id="client-delivery-street"
                                    name="client-delivery-number" placeholder="Número"
                                    wire:model="enderecoEntrega.numero">
                            </div>
                        </div>
                    </div>
                    <div class="client-dual-field">
                        <div class="client-address-margin">
                            <input class="form-control" type="text" id="client-delivery-complement"
                                name="client-delivery-complement" placeholder="Complemento"
                                wire:model="enderecoEntrega.complemento">
                        </div>
                        <div class="client-address-margin">
                            <input class="form-control" type="text" id="client-delivery-country"
                                name="client-delivery-district" placeholder="Bairro" wire:model="enderecoEntrega.bairro"
                               >
                        </div>
                    </div>
                    <div class="client-dual-field">
                        <div class="client-address-margin">
                            <input class="form-control" type="text" id="client-delivery-city"
                                name="client-delivery-city" placeholder="Cidade" wire:model="enderecoEntrega.cidade"
                               >
                        </div>
                        <div class="client-address-margin">
                            <select name="estado" id="estado" class="form-control" wire:model="enderecoEntrega.estado">
                                @foreach($estados as $est)
                                    <option value="{{$est}}">{{$est}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="client-data-save-btn">
                <button class="btn btn__primary" wire:click="save()">Salvar alterações</button>
            </div>
        </div>
    </div>
    <hr class="separator mt-0">
</section>
