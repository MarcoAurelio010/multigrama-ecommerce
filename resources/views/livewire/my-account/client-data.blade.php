<section>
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

        <div class="orders-container">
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
                            <input class="client-phone form-control" type="tel" id="client-phone" name="client-phone"
                                placeholder="(11) 98765-4321" wire:model="client.telefone" required>
                        </div>
                        <div style="width:100%">
                            <label for="client-birthday">Data Nascimento</label>
                            <input class="form-control" type="date" id="client-birthday" name="client-birthday"
                                wire:model="client.nascimento" required>
                        </div>
                    </div>
                    <div>
                        <label for="client-document">Cpf</label>
                        <input class="form-control" type="number" id="client-document" name="client-document"
                            wire:model="client.cpf" required>
                    </div>
                </div>
                <div class="client-data-2nd-line">
                    <div>
                        <label for="client-billing-zipcode">Endereço de Cobrança</label>
                        <div class="client-dual-field">
                            <div>
                                <input class="form-control" type="number" id="client-billing-zipcode"
                                    name="client-billing-zipcode" placeholder="CEP" pattern="[0-9-]*"
                                    onkeypress="return txtBoxFormat(this, '99999-999', event);" maxlength="9"
                                    wire:model="enderecoCobranca.cep" required>
                            </div>
                            <div class="client-dual-field-controller">
                                <input class="form-control" type="text" id="client-billing-street"
                                    name="client-billing-street" placeholder="Rua"
                                    wire:model="enderecoCobranca.endereco" required>
                            </div>
                            <div class="client-dual-field-controller">
                                <input class="form-control" type="text" id="client-billing-street"
                                    name="client-billing-number" placeholder="Número"
                                    wire:model="enderecoCobranca.numero" required>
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
                                name="client-billing-district" placeholder="Bairro" wire:model="enderecoCobranca.bairro"
                                required>
                        </div>
                    </div>
                    <div class="client-dual-field">
                        <div class="client-address-margin">
                            <input class="form-control" type="text" id="client-billing-city"
                                name="client-billing-city" placeholder="Cidade" wire:model="enderecoCobranca.cidade"
                                required>
                        </div>
                        <div class="client-address-margin">
                            <input class="form-control" type="text" id="client-billing-state"
                                name="client-billing-state" placeholder="Estado" wire:model="enderecoCobranca.estado"
                                required>
                        </div>

                    </div>
                    <div>
                        <label for="client-delivery-street" style="margin-top:40px">Endereço de Entrega</label>
                        <div class="client-dual-field">
                            <div>
                                <input class="form-control" type="number" id="client-delivery-zipcode"
                                    name="client-delivery-zipcode" placeholder="CEP" wire:model="enderecoEntrega.cep"
                                    required>
                            </div>
                            <div class="client-dual-field-controller">
                                <input class="form-control" type="text" id="client-delivery-street"
                                    name="client-delivery-street" placeholder="Rua"
                                    wire:model="enderecoEntrega.endereco" required>
                            </div>
                            <div class="client-dual-field-controller">
                                <input class="form-control" type="text" id="client-delivery-street"
                                    name="client-delivery-number" placeholder="Número"
                                    wire:model="enderecoEntrega.numero" required>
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
                                required>
                        </div>
                    </div>
                    <div class="client-dual-field">
                        <div class="client-address-margin">
                            <input class="form-control" type="text" id="client-delivery-city"
                                name="client-delivery-city" placeholder="Cidade" wire:model="enderecoEntrega.cidade"
                                required>
                        </div>
                        <div class="client-address-margin">
                            <input class="form-control" type="text" id="client-delivery-state"
                                name="client-delivery-state" placeholder="Estado" wire:model="enderecoEntrega.estado"
                                required>
                        </div>
                    </div>
                </div>
            </div>
            <div class="client-data-save-btn">
                <button class="btn btn__primary" wire:click="save()">Salvar alterações</button>
            </div>
        </div>
        {{-- MASKS --}}
        <script>
            $(document).ready(function($){
                var SPMaskBehavior = function(val) {
                        return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
                    },
                    spOptions = {
                        onKeyPress: function(val, e, field, options) {
                            field.mask(SPMaskBehavior.apply({}, arguments), options);
                        }
                    };

                $('.client-phone').mask(SPMaskBehavior, spOptions);
            });
        </script>
    </div>
    <hr class="separator mt-0">
</section>
