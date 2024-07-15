<div>
    <div class="footer">
        <div class="footer-main-information">
            <div>
                <img class="footer-logo" src="{{ asset('img/multigrama/footer_logo_white.png') }}" alt="">
                <div class="footer-navigation">
                    <div class="footer-navigation__section">
                        <p class="footer-title">ATENDIMENTO</p>

                        <ul class="footer-list">
                            <li>
                                <a href="{{ route('site.contact') }}">(11) 98135-9366</a>
                            </li>
                            <li>
                                <a href="{{ route('site.exchange') }}">(11) 4031-5525</a>
                            </li>
                            <li>
                                <a href="{{ route('site.exchange') }}">(11) 4031-3496</a>
                            </li>
                            <li>
                                <a href="{{ route('site.exchange') }}">vendas@multigrama.com.br</a>
                            </li>
                        </ul>
                    </div>

                    <div class="footer-navigation__section">
                        <p class="footer-title">DECORATIVA E ESPORTIVA</p>

                        <ul class="footer-list">
                            <li>
                                <a href="{{ route('site.contact') }}">(11) 98618-2629</a>
                            </li>
                            <li>
                                <a href="{{ route('site.exchange') }}">(11) 95003-8250</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="footer-images">
                {{-- <div class="footer-navigation">
                    <div class="footer-navigation__section">
                        <p class="footer-title">Dúvidas</p>
                        <ul class="footer-list">
                            <li><a href="{{ route('site.contact') }}">Contato</a></li>
                            <li><a href="{{ route('site.exchange') }}">Troca e Devolução</a></li>
                        </ul>
                    </div>
                </div> --}}
                <div class="footer-navigation__section">
                    <p class="footer-title">Institucional</p>
                    <ul class="footer-list">
                        <li><a href="{{ route('site.about') }}">Quem Somos</a></li>
                        <li><a href="{{ route('site.terms') }}">Termos e Condições</a></li>
                        <li><a href="{{ route('site.privacy') }}">Política de Privacidade</a></li>
                    </ul>
                </div>
                <div class="footer-navigation__section">
                    <p class="footer-title">Minha Conta</p>
                    <ul class="footer-list">
                        @if (Auth::check())
                            <form action="{{ route('logout') }}" id='form-logout' method="POST">
                                @csrf
                                <li><a href="javascript:{}"
                                        onclick="document.getElementById('form-logout').submit();">Sair</a></li>
                            </form>
                            @if (auth()->user()->isAdmin())
                                <li><a href="{{ route('admin.dashboard') }}">Painel Administrativo</a></li>
                            @else
                                <li><a href="{{ route('profile.data') }}">Minha Conta</a></li>
                                <li><a href="{{ route('profile.orders') }}">Meus Pedidos</a></li>
                            @endif
                        @else
                            <li><a href="{{ route('login') }}">Entrar</a></li>
                        @endif
                    </ul>
                </div>
                <div>
                    <p class="footer-title">Loja Segura</p>
                    <ul class="footer-list__security">
                        <li>
                            <a href="https://www.ssls.com/" target="_blank"><img
                                    src="{{ asset('img/default-assets/rodape_comodo_icn.svg') }}"
                                    alt="Comodo certificado SSL">
                            </a>
                        </li>

                        <li>
                            <a href="https://www.correios.com.br/" target="_blank"><img
                                    src="{{ asset('img/default-assets/rodape_correios_icn.svg') }}" alt="Correios">
                            </a>
                        </li>

                        <li>
                            <a href="https://safebrowsing.google.com/" target="_blank"><img
                                    src="{{ asset('img/default-assets/rodape_google_icn.svg') }}"
                                    alt="Google Safe Browsing">
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="footer-images__colums">
                    <p class="footer-title">Formas de Pagamento</p>
                    <ul class="footer-list__payment">
                        <li>
                            <img src="{{ asset('img/default-assets/rodape_visa_icn.svg') }}" alt="Cartão Visa">
                        </li>

                        <li>
                            <img src="{{ asset('img/default-assets/rodape_master_icn.svg') }}" alt="Cartão Mastercard">
                        </li>

                        <li>
                            <img src="{{ asset('img/default-assets/rodape_americanexpress_icn.svg') }}"
                                alt="American Express">
                        </li>
                        <li>
                            <img src="{{ asset('img/default-assets/rodape_dinners_icn.svg') }}" alt="Dinners Club">
                        </li>

                        <li>
                            <img src="{{ asset('img/default-assets/rodape_pagseguro_icn.svg') }}" alt="Pagseguro">
                        </li>

                        <li>
                            <img src="{{ asset('img/default-assets/rodape_boleto_icn.svg') }}" alt="Boleto">
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="footer-information">
            <div>
                <h3 class="footer-title">
                    Horário de atendimento
                </h3>
                <p class="footer-list">
                    Segunda à Sexta-feira das 08:00 às 19:00.
                </p>

                <h3 class="footer-title">
                    MULTI GRAMA
                </h3>
                <p class="footer-list">
                    Razão Social: Multigrama Comercio De Grama Sintetica Ltda - CNPJ: 11.519.993\0001-29
                </p>
                <p class="footer-list">
                    Endereço: Rod. Cap. Bardoino, 5900 - Jardim Sao Miguel, Bragança Paulista - SP, 12903-790
                </p>
            </div>
        </div>
    </div>

    <div class="footer-copyright-line">
        <p class="copyright-line__text">© Copyright {{ date('Y') }}
            <strong>{{ config('app.name', 'Laravel') }}</strong> - Todos os Direitos
            Reservados
        </p>
    </div>
</div>
