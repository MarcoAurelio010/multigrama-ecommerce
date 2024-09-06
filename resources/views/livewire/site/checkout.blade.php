<div>
    <span class="loading_class" wire:loading.delay>
        <i class="las la-spinner la-5x la-spin"></i>
    </span>
    <div class="checkout separator container">
        <div class="row mb-5">
            <div class="col-lg-4">
                <div class="checkout-step checkout-first-column d-flex align-items-center">
                    <span class="mr-3">1</span>
                    <div class="d-flex flex-column">
                        <h1 class="text-uppercase">Informações Pessoais</h1>
                        <small>*campos obrigatórios</small>
                    </div>
                </div>

                <div class="my-5 mb-4">
                    <div class="checkout-step-subtitle d-flex align-items-center mb-2">
                        <i class="las la-user mr-3"></i>
                        <h2>Dados Pessoais</h2>
                    </div>

                    <div class="ml">
                        <div class="row w-100">
                            @error('user.nome')
                                <span class="error p-2" style="color: red">{{ $message }}</span>
                            @enderror
                            <div class="col-md-12 p-2">
                                <input type="text" class="form-control" name="nome" wire:model="user.nome"
                                    placeholder="Nome*">
                            </div>
                        </div>
                        <div class="row w-100">
                            @error('user.telefone')
                                <span class="error p-2" style="color: red">{{ $message }}</span>
                            @enderror
                            <div class="col-md-12 p-2">
                                <input type="text" class="form-control phone_with_ddd" name="telefone"
                                    wire:model="user.telefone" placeholder="Celular*">
                            </div>
                        </div>
                        <div class="row w-100">
                            @error('user.cpf')
                                <span class="error p-2" style="color: red">{{ $message }}</span>
                            @enderror
                            <div class="col-md-12 p-2">
                                <input type="text" class="form-control cpf" name="cpf" wire:model="user.cpf"
                                    placeholder="CPF*">
                            </div>
                        </div>
                        <div class="row w-100">
                            @error('user.nascimento')
                                <span class="error p-2" style="color: red">{{ $message }}</span>
                            @enderror
                            <div class="col-md-12 p-2">
                                <input type="date" class="form-control" name="nascimento" id="nascimento"
                                    wire:model="user.nascimento">
                            </div>

                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="checkout-step-subtitle d-flex align-items-center mb-2">
                        <i class="las la-map-marker mr-3"></i>
                        <h2>Endereço de cobrança</h2>
                    </div>

                    <div class="ml">
                        <div class="row w-100">
                            @error('billingAddress.cep')
                                <span class="error col-md-12 p-2" style="color: red">{{ $message }}</span>
                            @enderror
                            <div class="col-md-6 p-2">
                                <input type="text" class="form-control cep" placeholder="CEP*" name="cep"
                                    wire:model.lazy="billingAddress.cep">
                            </div>
                            <div class="col-md-6 d-flex align-items-center justify-content-center p-2">
                                <a href="https://buscacepinter.correios.com.br/app/localidade_logradouro/index.php"
                                    target="blank" class="checkout-cep-input">Não sei meu CEP</a>
                            </div>
                        </div>
                        <div class="row w-100">
                            @error('billingAddress.endereco')
                                <span class="error p-2" style="color: red">{{ $message }}</span>
                            @enderror
                            <div class="col-md-12 p-2">
                                <input type="text" class="form-control" placeholder="Endereço*" name="endereco"
                                    wire:model.lazy="billingAddress.endereco">
                            </div>
                        </div>
                        <div class="row w-100">
                            @error('billingAddress.numero')
                                <span class="error p-2" style="color: red">{{ $message }}</span>
                            @enderror
                            <div class="col-md-6 p-2">
                                <input type="text" class="form-control" placeholder="Número*" name="numero"
                                    wire:model.lazy="billingAddress.numero">
                            </div>
                            <div class="col-md-6 p-2">
                                <input type="text" class="form-control" placeholder="Complemento" name="complemento"
                                    wire:model.lazy="billingAddress.complemento">
                            </div>
                        </div>
                        <div class="row w-100">
                            @error('billingAddress.bairro')
                                <span class="error p-2" style="color: red">{{ $message }}</span>
                            @enderror
                            <div class="col-md-12 p-2">
                                <input type="text" class="form-control" placeholder="Bairro*" name="bairro"
                                    wire:model.lazy="billingAddress.bairro">
                            </div>
                        </div>
                        <div class="row w-100">
                            @error('billingAddress.cidade')
                                <span class="error p-2" style="color: red">{{ $message }}</span>
                            @enderror
                            @error('billingAddress.estado')
                                <span class="error p-2" style="color: red">{{ $message }}</span>
                            @enderror
                            <div class="col-md-8 p-2">
                                <input type="text" class="form-control" placeholder="Cidade*" name="cidade"
                                    wire:model.lazy="billingAddress.cidade">
                            </div>
                            <div class="col-md-4 p-2">
                                <select id="billing-estado" name="billing-estado" class="form-control"
                                    wire:model.lazy="billingAddress.estado">
                                    <option value="null" selected disabled>Estado</option>
                                    <option value="AC">AC</option>
                                    <option value="AL">AL</option>
                                    <option value="AP">AP</option>
                                    <option value="AM">AM</option>
                                    <option value="BA">BA</option>
                                    <option value="CE">CE</option>
                                    <option value="DF">DF</option>
                                    <option value="ES">ES</option>
                                    <option value="GO">GO</option>
                                    <option value="MA">MA</option>
                                    <option value="MT">MT</option>
                                    <option value="MS">MS</option>
                                    <option value="MG">MG</option>
                                    <option value="PA">PA</option>
                                    <option value="PB">PB</option>
                                    <option value="PR">PR</option>
                                    <option value="PE">PE</option>
                                    <option value="PI">PI</option>
                                    <option value="RJ">RJ</option>
                                    <option value="RN">RN</option>
                                    <option value="RS">RS</option>
                                    <option value="RO">RO</option>
                                    <option value="RR">RR</option>
                                    <option value="SC">SC</option>
                                    <option value="SP">SP</option>
                                    <option value="SE">SE</option>
                                    <option value="TO">TO</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- <div>
                    <div class="checkout-step-subtitle d-flex align-items-center mb-2">
                        <i class="las la-map-marker mr-3"></i>
                        <h2>Endereço de entrega</h2>
                    </div>

                    <div class="d-flex my-4 ml">
                        <input type="checkbox" name="enderecoDeEntrega" id="enderecoDeEntrega" class="mr-2"
                            wire:model="sameBillingAddress" checked>
                        <label for="enderecoDeEntrega" class="mb-0">Enviar para o mesmo endereço</label>
                    </div>

                    <div class="ml delivery-address @if (!$sameBillingAddress) active @endif">
                        <div class="row w-100">
                            @error('deliveryAddress.cep')
                                <span class="error p-2 col-md-12" style="color: red">{{ $message }}</span>
                            @enderror
                            <div class="col-md-6 p-2">
                                <input type="text" class="form-control" placeholder="CEP*"
                                    wire:model.lazy="deliveryAddress.cep">
                            </div>
                            <div class="col-md-6 p-2 d-flex align-items-center justify-content-center">
                                <a href="https://buscacepinter.correios.com.br/app/localidade_logradouro/index.php"
                                    target="blank" class="checkout-cep-input">Não sei meu cep?</a>
                            </div>
                        </div>
                        <div class="row w-100">
                            @error('deliveryAddress.endereco')
                                <span class="error p-2" style="color: red">{{ $message }}</span>
                            @enderror
                            <div class="col-md-12 p-2">
                                <input type="text" class="form-control" placeholder="Endereço*"
                                    wire:model.lazy="deliveryAddress.endereco">
                            </div>
                        </div>
                        <div class="row w-100">
                            @error('deliveryAddress.numero')
                                <span class="error p-2" style="color: red">{{ $message }}</span>
                            @enderror
                            <div class="col-md-6 p-2">
                                <input type="text" class="form-control" placeholder="Número*"
                                    wire:model.lazy="deliveryAddress.numero">
                            </div>
                            <div class="col-md-6 p-2">
                                <input type="text" class="form-control" placeholder="Complemento"
                                    wire:model.lazy="deliveryAddress.complemento">
                            </div>
                        </div>
                        <div class="row w-100">
                            @error('deliveryAddress.bairro')
                                <span class="error p-2" style="color: red">{{ $message }}</span>
                            @enderror
                            <div class="col-md-12 p-2">
                                <input type="text" class="form-control" placeholder="Bairro*"
                                    wire:model.lazy="deliveryAddress.bairro">
                            </div>
                        </div>
                        <div class="row w-100">
                            @error('deliveryAddress.cidade')
                                <span class="error p-2" style="color: red">{{ $message }}</span>
                            @enderror
                            @error('deliveryAddress.estado')
                                <span class="error p-2" style="color: red">{{ $message }}</span>
                            @enderror
                            <div class="col-md-8 p-2">
                                <input type="text" class="form-control" placeholder="Cidade*"
                                    wire:model.lazy="deliveryAddress.cidade">
                            </div>
                            <div class="col-md-4 p-2">
                                <select id="delivery-estado" name="delivery-estado" class="form-control"
                                    wire:model="deliveryAddress.estado">
                                    <option value="null" selected disabled>Estado</option>
                                    <option value="AC">AC</option>
                                    <option value="AL">AL</option>
                                    <option value="AP">AP</option>
                                    <option value="AM">AM</option>
                                    <option value="BA">BA</option>
                                    <option value="CE">CE</option>
                                    <option value="DF">DF</option>
                                    <option value="ES">ES</option>
                                    <option value="GO">GO</option>
                                    <option value="MA">MA</option>
                                    <option value="MT">MT</option>
                                    <option value="MS">MS</option>
                                    <option value="MG">MG</option>
                                    <option value="PA">PA</option>
                                    <option value="PB">PB</option>
                                    <option value="PR">PR</option>
                                    <option value="PE">PE</option>
                                    <option value="PI">PI</option>
                                    <option value="RJ">RJ</option>
                                    <option value="RN">RN</option>
                                    <option value="RS">RS</option>
                                    <option value="RO">RO</option>
                                    <option value="RR">RR</option>
                                    <option value="SC">SC</option>
                                    <option value="SP">SP</option>
                                    <option value="SE">SE</option>
                                    <option value="TO">TO</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>

            <div class="col-lg-4 checkout-middle-column">
                <div class="checkout-step d-flex align-items-center">
                    <span class="mr-3">2</span>
                    <h1 class="text-uppercase">Entrega</h1>
                </div>

                <div class="checkout-step-subtitle d-flex align-items-center mb-2 mt-4">
                    <i class="las la-truck mr-3"></i>
                    <h2>Dados Pessoais</h2>
                </div>


                <div class="ml mb-2">
                    <p class="mb-2">A Combinar</p>
                    <p>
                        Assim que concluir a compra entregaremos em contato para orçarmos sua entrega.
                    </p>
                </div>

                {{-- @if (count($optionShipping) === 0)
                <div class=" d-flex align-items-center mb-2">
                    <p>Preencha o CEP para calcular a entrega.</p>
                </div>
                @endif
                @error('methodShippingSelected')
                    <span class="error p-2" style="color: red">{{ $message }}</span>
                @enderror
                <div class="mb-5"></div>
                @foreach ($optionShipping as $courrier => $services)
                <div class="checkout-step-subtitle d-flex align-items-center mb-2">
                    <i class="las la-truck mr-3"></i>
                    <h2> {{ $courrier }}</h2>
                </div>
                    @foreach ($services as $shipping)
                        <div class="ml d-flex flex-column">
                            <label for="shipping" class="mb-3">
                                <input
                                    type="radio" name="shipping" id="{{ $shipping['id'] }}" value="{{ $shipping['id'] }}"
                                    wire:model="methodShippingSelected" class="mr-1">
                                {{ $shipping['service'] }} - Em média
                                {{ $shipping['deadline'] }}
                                dia(s) ({{ formatPrice($shipping['value']) }})
                            </label>
                            </div>
                    @endforeach
                @endforeach --}}
                <hr>

                <form action="" id="formPayment">
                    <input type="hidden" name="hashPayment" id="hashPayment" wire:model="hashPayment">
                    <input type="hidden" name="tokenCreditCard" id="tokenCreditCard" wire:model="tokenCreditCard">
                    <div class="checkout-step d-flex align-items-center mt-5">
                        <span class="mr-3">3</span>
                        <h1 class="text-uppercase">Pagamento</h1>
                    </div>
                    @error('methodPayment')
                        <span class="error p-2" style="color: red;">{{ $message }}</span>
                    @enderror
                    <div class="mb-5"></div>
                    <div class="checkout-step-subtitle d-flex align-items-center mb-2">
                        <i class="las la-coins mr-3"></i>
                        <h2>Forma de pagamento</h2>
                    </div>

                    {{-- <div class="ml">
                        <label for="pagamentoCartaoDebito" class="mb-3 d-flex align-items-center">
                            <i class="las la-credit-card mr-2"></i>
                            <input type="radio" name="methodPayment" id="methodPayment" class="inputToggle mr-1"
                                value="eft" wire:model="methodPayment" onchange="checkHasHash()">
                            PagSeguro - Débito online
                        </label>
                    </div> --}}
                    {{--  <div class="input-toggle-content @if ($methodPayment === 'eft') active @endif ml">
                        <div class="d-flex align-items-center row w-100">
                            @error('bankEft')
                                <span class="error p-2" style="color: red;">{{ $message }}</span>
                            @enderror
                            <div class="col-md-2 p-1 ml-4">Banco</div>
                            <div class="col-md-7 p-1">
                                <select name="" id="brandsAvailable" class="form-control" wire:model="bankEft">
                                    <option value="null" selected disabled>Selecione</option>
                                    @foreach ($optionsEft as $option)
                                        <option value="{{ $option['name'] }}"
                                            @if ($option['status'] !== 'AVAILABLE') disabled @endif>
                                            {{ $option['displayName'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <hr> --}}

                    <div class="ml">
                        <label for="pagamentoBoleto" class="d-flex align-items-center mb-3">
                            <img src="{{ asset('img/default-assets/boleto_icn.png') }}" class="mr-2"
                                width="27" alt="">
                            <input type="radio" name="methodPayment" id="methodPayment"
                                class="inputToggleBoleto mr-1" value="boleto" wire:model="methodPayment">
                            PagSeguro - Boleto
                        </label>
                    </div>

                    <hr>

                    <div class="ml">
                        <label for="pagamentoCartaoCredito" class="d-flex align-items-center mb-3">
                            <i class="las la-credit-card mr-2"></i>
                            <input type="radio" name="methodPayment" id="methodPayment" class="inputToggle mr-1"
                                value="creditCard" wire:model="methodPayment">
                            PagSeguro - Cartão de Crédito
                        </label>
                        <input type="hidden" name='brandCreditCard' id='brandCreditCard'
                            wire:model="brandCreditCard">
                    </div>
                    <div class="input-toggle-content @if ($methodPayment === 'creditCard') active @endif ml">
                        <div class="row w-100 p-2">
                            @error('tokenCreditCard')
                                <span class="error p-2" style="color: red;">{{ $message }}</span>
                            @enderror

                            @error('brandCreditCard')
                                <span class="error p-2" style="color: red;">{{ $message }}</span>
                            @enderror

                            @error('numberCard')
                                <span class="error p-2" style="color: red;">{{ $message }}</span>
                            @enderror
                            <input type="text" class="form-control" id="numCartao" placeholder="Número do cartão"
                                wire:model.lazy="numberCard">
                            @if ($brandCreditCard)
                                <img src='https://stc.pagseguro.uol.com.br/public/img/payment-methods-flags/68x30/{{ $brandCreditCard }}.png'
                                    class='payment_card_header_img'>
                            @endif
                        </div>
                        <div class="row w-100 p-2">
                            @error('nameCard')
                                <span class="error p-2" style="color: red;">{{ $message }}</span>
                            @enderror
                            <input type="text" class="form-control" id="nomeImpressoCartao"
                                placeholder="Nome impresso no cartão" wire:model.lazy="nameCard">
                        </div>
                        <div class="row w-100 p-2">
                            @error('documentIdCard')
                                <span class="error p-2" style="color: red;">{{ $message }}</span>
                            @enderror
                            <input type="text" class="form-control cpf"
                                placeholder="CPF/CNPJ do titular do cartão" wire:model.lazy="documentIdCard">
                        </div>

                        <div class="d-flex align-items-center row w-100">

                            @error('expirationMonthCard')
                                <span class="error p-2" style="color: red;">{{ $message }}</span>
                            @enderror
                            @error('expirationYearCard')
                                <span class="error p-2" style="color: red;">{{ $message }}</span>
                            @enderror
                            <div class="col-md-4 p-1">Validade</div>
                            <div class="col-md-4 p-1">
                                <select name="" id="expMonthCreditCard" class="form-control"
                                    wire:model.lazy="expirationMonthCard">
                                    <option value="null" disabled>Mês</option>
                                    <option value="1">Janeiro</option>
                                    <option value="2">Fevereiro</option>
                                    <option value="3">Março</option>
                                    <option value="4">Abril</option>
                                    <option value="5">Maio</option>
                                    <option value="6">Junho</option>
                                    <option value="7">Julho</option>
                                    <option value="8">Agosto</option>
                                    <option value="9">Setembro</option>
                                    <option value="10">Outubro</option>
                                    <option value="11">Novembro</option>
                                    <option value="12">Dezembro</option>
                                </select>
                            </div>
                            <div class="col-md-4 p-1">
                                <select name="" id="expYearCreditCard" class="form-control"
                                    wire:model.lazy="expirationYearCard">
                                    <option value="null" disabled>Ano</option>
                                    @for ($i = date('Y'); $i <= date('Y') + 12; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div class="row w-100">
                            @error('cvv')
                                <span class="error p-2" style="color: red;">{{ $message }}</span>
                            @enderror
                            <div class="col-md-8 d-flex align-items-center p-1">
                                <label for="cvv_credit" class="m-0">Código de segurança</label>
                            </div>
                            <div class="col-md-4 p-1">
                                <input type="text" name="cvv_credit" class="form-control" placeholder="CVV"
                                    id="cvvCreditCard" wire:model.lazy="cvv">
                            </div>
                        </div>
                        <div class="row w-100 p-1">
                            @if ($errors->has('installmentSelected'))
                                @error('installmentSelected')
                                    <span class="error p-2" style="color: red;">{{ $message }}</span>
                                @enderror
                            @elseif($errors->has('installmentAmount'))
                                @error('installmentAmount')
                                    <span class="error p-2" style="color: red;">{{ $message }}</span>
                                @enderror
                            @endif
                            <select name="installment_months" id="installment_months" class="form-control"
                                wire:model="installmentSelected">
                                <option value="null" disabled>Parcelamento</option>
                                @foreach ($optionsInstallments as $optionInstallment)
                                    <option value="{{ $optionInstallment['quantity'] }}">
                                        {{ $optionInstallment['quantity'] . 'x de ' . formatPrice($optionInstallment['installmentAmount']) . ($optionInstallment['interestFree'] ? ' Sem juros' : ' Com juros') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-4 checkout-revision">
                <div class="checkout-step d-flex align-items-center mb-5">
                    <span class="mr-3">4</span>
                    <h1 class="text-uppercase">Revisão do pedido</h1>
                </div>

                <table class="w-100">
                    <tr>
                        <th style="width:60px"></th>
                        <th></th>
                        <th><strong>Preço</strong></th>
                        <th>Quant.</th>
                        <th style="width:25px"></th>
                    </tr>
                    @foreach ($products as $product)
                        <tr>
                            <td>
                                @if (isset($product['product_combined']['imagens'][0]) &&
                                        isset($product['product_combined']['imagens'][0]['source']) &&
                                        !blank($product['product_combined']['imagens'][0]['source']))
                                    <img src="{{ asset('img/uploads/products/' . $product['product_combined']['imagens'][0]['source']) }}"
                                        width="60" height="60" alt="Imagem em miniatura do produto">
                                @elseif(isset($product['product_combined']['produto']['imagens'][0]) &&
                                        isset($product['product_combined']['produto']['imagens'][0]['source']) &&
                                        !blank($product['product_combined']['produto']['imagens'][0]['source']))
                                    <img src="{{ asset('img/uploads/products/' . $product['product_combined']['produto']['imagens'][0]['source']) }}"
                                        width="60" height="60" alt="Imagem em miniatura do produto">
                                @else
                                    <img src="{{ asset('img/uploads/products/produto_placeholder.jpg') }}"
                                        width="60" height="60" alt="Imagem em miniatura do produto">
                                @endif
                            </td>
                            <td><strong>{{ $product['product_combined']['nome'] }}</strong></td>
                            <td>{{ formatPrice($product['product_combined']['preco']) }}</td>
                            <td>x{{ $product['quantity'] }}</td>
                            <td><a wire:click="$emit('deleteProductToConfirm',{{ $product['product_combined']['id'] }})"
                                    title="Remover produto"><i class="las la-trash-alt"></i></a></td>
                        </tr>
                    @endforeach

                    <tr class="checkout-payment">
                        <td></td>
                        <td>Subtotal</td>
                        <td colspan="2">{{ formatPrice($subTotal) }}</td>
                    </tr>

                    <tr class="checkout-payment">
                        <td></td>
                        <td>Frete</td>
                        <td colspan="2">{{ formatPrice($shippingSelected['value'] ?? 0) }}</td>
                    </tr>

                    <tr class="checkout-payment">
                        <td></td>
                        <td><strong>Total</strong></td>
                        <td colspan="2"><strong>{{ formatPrice($valueTotal) }}</strong>
                            <input type="hidden" name="amount" id="amount" wire:model="valueTotal">
                        </td>
                    </tr>
                </table>

                <button type="button" onclick="submitForm()" class="checkout-submit-btn">Finalizar</button>
            </div>
        </div>
    </div>
    <script>
        /*    window.addEventListener('load', event => {
                // ----------- CONFIGURAR SESSION ID --------------
                PagSeguroDirectPayment.setSessionId('{{ $sessionId }}');

                // Busca os bancos disponíveis para eft
                getBanksEFTPagSeguro();

            }) */

        /* // ---------- VERIFICA SE A HASH JÁ FOI INSERIDA E PREENCHE SE NÃO FOI --------
        function checkHasHash() {
            let hashElement = $('#hashPayment').val();
            if (!hashElement || hashElement === 'undefined' || hashElement === '') {
                PagSeguroDirectPayment.onSenderHashReady(function(response) {
                    if (response.status == 'error') {
                        console.log('error', 'onSenderHashReady', response);
                        return false;
                    }
                    var hash = response.senderHash;
                    @this.set('hashPayment', hash);
                });
            }
        } */

        /* // ----------- BUSCAR BANDEIRA DO CARTAO ----------
            window.addEventListener('getBrandCard', (event) => {
                var numberCard = event.detail;
                PagSeguroDirectPayment.getBrand({
                    cardBin: numberCard,
                    success: function(response) {
                        var nameBrand = response.brand.name;
                        @this.set('brandCreditCard', nameBrand);
                    },
                    error: function(response) {
                        @this.set('brandCreditCard', null);
                        console.log('error', 'getBrand', response);
                        return false;
                    }
                });
            })
     */
        // ----------- BUSCAR PARCELAMENTOS ----------
        /* window.addEventListener('updatedValueTotal', (event) => {
            var cardNumber = event.detail;
            getInstalmentsPagSeguro(cardNumber);
        })
        window.addEventListener('calculateInstallments', (event) => {
            var cardNumber = event.detail;
            getInstalmentsPagSeguro(cardNumber);
        })

        function getInstalmentsPagSeguro(brandCard) {
            var amountTotal = $('#amount').val();
            // TODO: quantidade de parcelas sem juros, pode ser definida pela conta ou passado por param: maxInstallmentNoInterest MIN: 2
            PagSeguroDirectPayment.getInstallments({
                amount: amountTotal,
                maxInstallmentNoInterest: <?php echo config('pagseguro.max_installments_without_tax'); ?>,
                brand: brandCard,
                success: function(response) {
                    var installments = response.installments;
                    Livewire.emit('changeInstallments', installments);
                },
                error: function(response) {
                    console.log('error', 'getInstallments', response);
                }
            });
        } */
        // ---------- CRIA UM TOKEN PARA O CARTAO DE CREDITO ------------
        function encryptCreditCard() {
            const nomeImpressoCartao = $('#nomeImpressoCartao').val();
            const numberCard = $('#numCartao').val();
            const expMonth = $('#expMonthCreditCard').val();
            const expYear = $('#expYearCreditCard').val();
            const cvvCard = $('#cvvCreditCard').val();

            const card = PagSeguro.encryptCard({
                publicKey: '{{ $pagseguroPublicKey }}',
                holder: nomeImpressoCartao,
                number: numberCard,
                expMonth: expMonth,
                expYear: expYear,
                securityCode: cvvCard,
            });

            const encrypted = card.encryptedCard;
            const hasErrors = card.hasErrors;
            const errors = card.errors;

            if (hasErrors) {
                console.log('error', 'encryptCard', errors);
                return null;
            }

            console.log('success', 'encryptCard', encrypted);
            return encrypted;

            /* PagSeguroDirectPayment.createCardToken({
                cardNumber: numberCard,
                brand: brandCard,
                cvv: cvvCard,
                expirationMonth: expMonth,
                expirationYear: expYear,
                success: function(response) {
                    var tokenCredit = response.card.token;
                    @this.set('tokenCreditCard', tokenCredit);
                    @this.finish();
                },
                error: function(response) {
                    console.log('error', 'createCardToken', response);
                    @this.set('tokenCreditCard', null);
                    @this.finish();
                },
            }); */

        }

        /* // ---------- BUSCAR BANCOS DISPONÍVEIS PARA EFT ------------
        window.addEventListener('getBanksEft', event => {
            getBanksEFTPagSeguro();
        })

        function getBanksEFTPagSeguro() {
            var amountTotal = $('#amount').val();
            PagSeguroDirectPayment.getPaymentMethods({
                amount: amountTotal,
                success: function(response) {
                    var optionsBrands = response.paymentMethods.ONLINE_DEBIT.options;
                    @this.set('optionsEft', optionsBrands);
                },
                error: function(response) {
                    console.log('error', 'getPaymentMethods', response);
                }
            });
        } */
        function submitForm() {
            @this.set('tokenCreditCard', encryptCreditCard());
            @this.finish();
        }
    </script>
    <hr class="mt-0">
</div>
