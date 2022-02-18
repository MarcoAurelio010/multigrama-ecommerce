<div>
    <form action="">
        <div class="checkout container separator">
            <div class="row">
                <div class="col-lg-4">
                    <div class="checkout-step checkout-first-column d-flex align-items-center">
                        <span class="mr-3">1</span>
                        <div class="d-flex flex-column">
                            <h1 class="text-uppercase">Informações Pessoais</h1>
                            <small>*campos obrigatórios</small>
                        </div>
                    </div>

                    <div class="d-flex my-5 ml">
                        <label for="pessoaFisica" class="m-0">
                            <input type="radio" name="tipoDePessoa" id="pessoaFisica" class="mr-1">
                            pessoa física
                        </label>
                        <label for="pessoaJuridica" class="m-0">
                            <input type="radio" name="tipoDePessoa" id="pessoaJuridica" class="mr-1 ml-4">
                            pessoa jurídica
                        </label>
                    </div>

                    <div class="mb-4">
                        <div class="checkout-step-subtitle d-flex align-items-center mb-2">
                            <i class="las la-user mr-3"></i>
                            <h2>Dados Pessoais</h2>
                        </div>

                        <div class="ml">
                            <div class="row w-100">
                                <div class="col-md-6 p-2">
                                    <input type="text" class="form-control" placeholder="Nome*">
                                </div>
                                <div class="col-md-6 p-2">
                                    <input type="text" class="form-control" placeholder="Sobrenome*">
                                </div>
                            </div>
                            <div class="row w-100">
                                <div class="col-md-6 p-2">
                                    <input type="text" class="form-control phone_with_ddd" placeholder="Celular*">
                                </div>
                                <div class="col-md-6 p-2">
                                    <input type="text" class="form-control telephone" placeholder="Telefone">
                                </div>
                            </div>
                            <div class="row w-100">
                                <div class="col-md-12 p-2">
                                    <input type="text" class="form-control cpf" placeholder="CPF*">
                                </div>
                            </div>
                            <div class="row w-100">
                                <div class="col-md-3 p-2">
                                    <select name="dia" id="dia" class="form-control">
                                        <option value="" selected disabled>Dia</option>
                                        <option value="">1</option>
                                        <option value="">2</option>
                                    </select>
                                </div>
                                <div class="col-md-3 p-2">
                                    <select name="dia" id="dia" class="form-control">
                                        <option value="" selected disabled>Mês</option>
                                        <option value="Janeiro" >Janeiro</option>
                                        <option value="Fevereiro" >Fevereiro</option>
                                        <option value="Março" >Março</option>
                                        <option value="Abril" >Abril</option>
                                        <option value="Maio" >Maio</option>
                                        <option value="Junho" >Junho</option>
                                        <option value="Julho" >Julho</option>
                                        <option value="Agosto" >Agosto</option>
                                        <option value="Setembro" >Setembro</option>
                                        <option value="Outubro" >Outubro</option>
                                        <option value="Novembro" >Novembro</option>
                                        <option value="Dezembro" >Dezembro</option>
                                    </select>
                                </div>
                                <div class="col-md-3 p-2">
                                    <select name="dia" id="dia" class="form-control">
                                        <option value="" selected disabled>Ano</option>
                                        <option value="">2022</option>
                                        <option value="">2021</option>
                                    </select>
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
                                <div class="col-md-6 p-2">
                                    <input type="text" class="form-control cep" placeholder="CEP*">
                                </div>
                                <div class="col-md-6 p-2 d-flex align-items-center justify-content-center">
                                    <a href="#" class="checkout-cep-input">Não sei meu CEP</a>
                                </div>
                            </div>
                            <div class="row w-100">
                                <div class="col-md-12 p-2">
                                    <input type="text" class="form-control" placeholder="Endereço*">
                                </div>
                            </div>
                            <div class="row w-100">
                                <div class="col-md-6 p-2">
                                    <input type="text" class="form-control" placeholder="Número*">
                                </div>
                                <div class="col-md-6 p-2">
                                    <input type="text" class="form-control" placeholder="Complemento">
                                </div>
                            </div>
                            <div class="row w-100">
                                <div class="col-md-12 p-2">
                                    <input type="text" class="form-control" placeholder="Bairro*">
                                </div>
                            </div>
                            <div class="row w-100">
                                <div class="col-md-8 p-2">
                                    <input type="text" class="form-control" placeholder="Cidade*">
                                </div>
                                <div class="col-md-4 p-2">
                                    <select name="dia" id="dia" class="form-control">
                                        <option value="" selected disabled>Estado</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="checkout-step-subtitle d-flex align-items-center mb-2">
                            <i class="las la-map-marker mr-3"></i>
                            <h2>Endereço de entrega</h2>
                        </div>

                        <div class="d-flex my-4 ml">
                            <input type="checkbox" name="enderecoDeEntrega" id="enderecoDeEntrega" class="mr-2" checked>
                            <label for="enderecoDeEntrega" class="mb-0">Enviar para o mesmo endereço</label>
                        </div>

                        <div class="ml delivery-address">
                            <div class="row w-100">
                                <div class="col-md-6 p-2">
                                    <input type="text" class="form-control" placeholder="CEP*">
                                </div>
                                <div class="col-md-6 p-2 d-flex align-items-center justify-content-center">
                                    <a href="#" class="checkout-cep-input">Não sei meu cep?</a>
                                </div>
                            </div>
                            <div class="row w-100">
                                <div class="col-md-12 p-2">
                                    <input type="text" class="form-control" placeholder="Endereço*">
                                </div>
                            </div>
                            <div class="row w-100">
                                <div class="col-md-6 p-2">
                                    <input type="text" class="form-control" placeholder="Número*">
                                </div>
                                <div class="col-md-6 p-2">
                                    <input type="text" class="form-control" placeholder="Complemento">
                                </div>
                            </div>
                            <div class="row w-100">
                                <div class="col-md-12 p-2">
                                    <input type="text" class="form-control" placeholder="Bairro*">
                                </div>
                            </div>
                            <div class="row w-100">
                                <div class="col-md-8 p-2">
                                    <input type="text" class="form-control" placeholder="Cidade*">
                                </div>
                                <div class="col-md-4 p-2">
                                    <select name="dia" id="dia" class="form-control">
                                        <option value="" selected disabled>Estado</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 checkout-middle-column">
                    <div class="checkout-step d-flex align-items-center mb-5">
                        <span class="mr-3">2</span>
                        <h1 class="text-uppercase">Entrega</h1>
                    </div>

                    <div class="checkout-step-subtitle d-flex align-items-center mb-2">
                        <i class="las la-truck mr-3"></i>
                        <h2>Correios</h2>
                    </div>

                    <div class="ml d-flex flex-column">
                        <label for="entregaSedex" class="mb-3">
                            <input type="radio" name="tipoDeFrete" id="entregaSedex" class="mr-1">
                            Sedex - Em média x dia(s) (R$xx,xx)
                        </label>
                        <label for="entregaPac" class="mb-3">
                            <input type="radio" name="tipoDeFrete" id="entregaPac" class="mr-1">
                            Pac - Em média x dia(s) (R$xx,xx)
                        </label>
                    </div>
                    
                    <hr>

                    <div class="checkout-step d-flex align-items-center mt-5 mb-5">
                        <span class="mr-3">3</span>
                        <h1 class="text-uppercase">Pagamento</h1>
                    </div>

                    <div class="ml">
                        <label for="pagamentoCartaoDebito" class="mb-3 d-flex align-items-center">
                            <i class="las la-credit-card mr-2"></i>
                            <input type="radio" name="tipoDePagamento" id="pagamentoCartaoDebito" class="inputToggle mr-1">
                            PagSeguro - Cartão de Débito
                        </label>
                    </div>

                    <div class="input-toggle-content ml">
                        <div class="row w-100 p-2">
                            <input type="text" class="form-control credit-card" placeholder="Número do cartão">
                        </div>
                        <div class="row w-100 p-2">
                            <input type="text" class="form-control" placeholder="Nome impresso no cartão">
                        </div>
                        <div class="row w-100 p-2">
                            <input type="text" class="form-control cpf" placeholder="CPF/CNPJ do titular do cartão">
                        </div>

                        <div class="d-flex align-items-center row w-100">
                            <div class="col-md-5 p-1">Validade</div>
                            <div class="col-md-4 p-1">
                                <select name="" id="" class="form-control">
                                    <option value="" selected disabled>Mês</option>
                                    <option value="Janeiro" >Janeiro</option>
                                    <option value="Fevereiro" >Fevereiro</option>
                                    <option value="Março" >Março</option>
                                    <option value="Abril" >Abril</option>
                                    <option value="Maio" >Maio</option>
                                    <option value="Junho" >Junho</option>
                                    <option value="Julho" >Julho</option>
                                    <option value="Agosto" >Agosto</option>
                                    <option value="Setembro" >Setembro</option>
                                    <option value="Outubro" >Outubro</option>
                                    <option value="Novembro" >Novembro</option>
                                    <option value="Dezembro" >Dezembro</option>
                                </select>
                            </div>
                            <div class="col-md-3 p-1">
                                <select name="" id="" class="form-control">
                                    <option value="" selected disabled>Ano</option>
                                    <option value="2022" >2022</option>
                                    <option value="2023" >2023</option>
                                    <option value="2024" >2024</option>
                                    <option value="2025" >2025</option>
                                    <option value="2026" >2026</option>
                                    <option value="2027" >2027</option>
                                    <option value="2028" >2028</option>
                                    <option value="2029" >2029</option>
                                    <option value="2030" >2030</option>
                                    <option value="2031" >2031</option>
                                    <option value="2032" >2032</option>
                                    <option value="2033" >2033</option>
                                </select>
                            </div>
                        </div>
                        <div class="row w-100">
                            <div class="col-md-8 p-1 d-flex align-items-center">
                                <label for="cvvdebito" class="m-0">Código de segurança</label>
                            </div>
                            <div class="col-md-4 p-1">
                                <input type="text" name="cvvdebito" class="form-control" placeholder="CVV">
                            </div>
                        </div>
                        <div class="row w-100 p-1">
                            <select name="" id="" class="form-control">
                                <option value="" selected disabled>Parcelamento</option>
                            </select>
                        </div>
                    </div>

                    <hr>

                    <div class="ml">
                        <label for="pagamentoBoleto" class="mb-3 d-flex align-items-center">
                            <img src="{{asset('img/default-assets/boleto_icn.png')}}" class="mr-2" width="27" alt="">
                            <input type="radio" name="tipoDePagamento" id="pagamentoBoleto" class="inputToggleBoleto mr-1">
                            PagSeguro - Boleto
                        </label>
                    </div>

                    <hr>

                    <div class="ml">
                        <label for="pagamentoCartaoCredito" class="mb-3 d-flex align-items-center">
                            <i class="las la-credit-card mr-2"></i>
                            <input type="radio" name="tipoDePagamento" id="pagamentoCartaoCredito" class="inputToggle mr-1">
                            PagSeguro - Cartão de Crédito
                        </label>
                    </div>

                    <div class="input-toggle-content ml">
                        <div class="row w-100 p-2">
                            <input type="text" class="form-control credit-card" placeholder="Número do cartão">
                        </div>
                        <div class="row w-100 p-2">
                            <input type="text" class="form-control" placeholder="Nome impresso no cartão">
                        </div>
                        <div class="row w-100 p-2">
                            <input type="text" class="form-control cpf" placeholder="CPF/CNPJ do titular do cartão">
                        </div>

                        <div class="d-flex align-items-center row w-100">
                            <div class="col-md-5 p-1">Validade</div>
                            <div class="col-md-4 p-1">
                                <select name="" id="" class="form-control">
                                    <option value="" selected disabled>Mês</option>
                                    <option value="Janeiro" >Janeiro</option>
                                    <option value="Fevereiro" >Fevereiro</option>
                                    <option value="Março" >Março</option>
                                    <option value="Abril" >Abril</option>
                                    <option value="Maio" >Maio</option>
                                    <option value="Junho" >Junho</option>
                                    <option value="Julho" >Julho</option>
                                    <option value="Agosto" >Agosto</option>
                                    <option value="Setembro" >Setembro</option>
                                    <option value="Outubro" >Outubro</option>
                                    <option value="Novembro" >Novembro</option>
                                    <option value="Dezembro" >Dezembro</option>
                                </select>
                            </div>
                            <div class="col-md-3 p-1">
                                <select name="" id="" class="form-control">
                                    <option value="" selected disabled>Ano</option>
                                    <option value="2022" >2022</option>
                                    <option value="2023" >2023</option>
                                    <option value="2024" >2024</option>
                                    <option value="2025" >2025</option>
                                    <option value="2026" >2026</option>
                                    <option value="2027" >2027</option>
                                    <option value="2028" >2028</option>
                                    <option value="2029" >2029</option>
                                    <option value="2030" >2030</option>
                                    <option value="2031" >2031</option>
                                    <option value="2032" >2032</option>
                                    <option value="2033" >2033</option>
                                </select>
                            </div>
                        </div>
                        <div class="row w-100">
                            <div class="col-md-8 p-1 d-flex align-items-center">
                                <label for="cvvdebito" class="m-0">Código de segurança</label>
                            </div>
                            <div class="col-md-4 p-1">
                                <input type="text" name="cvvdebito" class="form-control" placeholder="CVV">
                            </div>
                        </div>
                        <div class="row w-100 p-1">
                            <select name="" id="" class="form-control">
                                <option value="" selected disabled>Parcelamento</option>
                            </select>
                        </div>
                    </div>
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
                            <th style="width:25px"></th>
                        </tr>
                        <tr>
                            <td><img src="{{asset('img/demo-project/instagram_tenis2_img.jpg')}}" width="60" height="60" alt=""></td>
                            <td><strong>Tênis Nike</strong></td>
                            <td>R$ 240,99</td>
                            <td><a href="#" title="Remover produto"><i class="las la-trash-alt"></i></a></td>
                        </tr>
                        <tr>
                            <td><img src="{{asset('img/demo-project/instagram_tenis2_img.jpg')}}" width="60" height="60" alt=""></td>
                            <td><strong>Tênis Nike</strong></td>
                            <td>R$ 240,99</td>
                            <td><a href="#" title="Remover produto"><i class="las la-trash-alt"></i></a></td>
                        </tr>
                        <tr>
                            <td><img src="{{asset('img/demo-project/instagram_tenis2_img.jpg')}}" width="60" height="60" alt=""></td>
                            <td><strong>Tênis Nike</strong></td>
                            <td>R$ 240,99</td>
                            <td><a href="#" title="Remover produto"><i class="las la-trash-alt"></i></a></td>
                        </tr>

                        <tr class="checkout-payment">
                            <td></td>
                            <td>Subtotal</td>
                            <td>R$ 240,99</td>
                            <td></td>
                        </tr>

                        <tr class="checkout-payment">
                            <td></td>
                            <td>Frete</td>
                            <td>R$ 14,40</td>
                            <td></td>
                        </tr>

                        <tr class="checkout-payment">
                            <td></td>
                            <td><strong>Total</strong></td>
                            <td><strong>R$ 255,39</strong></td>
                            <td></td>
                        </tr>
                    </table>

                    <button type="submit" class="checkout-submit-btn">Finalizar</button>
                </div>
            </div>
        </div>
    </form>
</div>

