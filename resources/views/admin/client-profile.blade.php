@extends('layouts.modal')

@section('content')

<form action="">
    <header class="admin__header mb-0">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div class="admin__header__block">
                    <a href="#" class="btn__admin__return" title="Voltar">
                        <img src="{{asset('img/default-assets/banner_setaesq_icn.svg')}}" alt="Seta apontando para esquerda">
                        <h1 class="admin__header__title">
                            Clientes
                        </h1>
                    </a>
                </div>
                <button type="submit" title="Salvar">
                    <img src="{{asset('img/default-assets/disket_banner_icn.svg')}}" alt="Disquete">
                </button>
            </div>
        </div>
    </header>
    
    <div class="container">
        <div class="profile-informations mt-5 mb-5">
            <div class="profile-input-grid">
                <div class="d-flex align-items-center input-2-columns">
                    <div class="client-profile-image">
                        <div class="drag-image">
                            <div class="img-preview"></div>
                            <input type='file' class="choose-file drag-image-input" />
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <img class="ml-3 mr-2" src="{{asset('img/default-assets/menu_clientesb_icn.svg')}}" alt="Cliente">
                        <label class="profile-client-label" for="client">Sr. Lorem Ipsum</label>
                    </div>
                </div>
                <div class="input-2-columns d-flex flex-column mt-4">
                    <label for="name" class="text-uppercase">Nome</label>
                    <input type="text" class="form-control">
                </div>
                <div class="input-2-columns d-flex flex-column">
                    <label for="name" class="text-uppercase">E-mail</label>
                    <input type="text" class="form-control">
                </div>
                <div class="d-flex flex-column">
                    <label for="name" class="text-uppercase">Telefone</label>
                    <input type="text" class="form-control phone_with_ddd">
                </div>
                <div class="d-flex flex-column">
                    <label for="name" class="text-uppercase">Data Nascimento</label>
                    <input type="text" class="form-control date">
                </div>
                <div class="input-2-columns d-flex flex-column mt-4">
                    <label for="name" class="text-uppercase">Endereço de Cobrança</label>
                    <input type="text" class="form-control">
                </div>
                <input type="text" class="form-control">
                <input type="text" class="form-control">
                <input type="text" class="form-control">
                <input type="text" class="form-control">
                <div class="input-2-columns d-flex flex-column mt-4">
                    <label for="name" class="text-uppercase">Endereço de Entrega</label>
                    <input type="text" class="form-control">
                </div>
                <input type="text" class="form-control">
                <input type="text" class="form-control">
                <input type="text" class="form-control">
                <input type="text" class="form-control">
                <div class="input-2-columns d-flex flex-column mt-4">
                    <label for="name" class="text-uppercase">CPF/CNPJ</label>
                    <input type="text" class="form-control">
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
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                            <tr>
                                <td class="text-center py-1">#100054325</td>
                                <td class="text-center py-1">10/10/2021</td>
                                <td class="text-center py-1">Enviado</td>
                                <td class="text-center py-1">R$ 350,00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection
