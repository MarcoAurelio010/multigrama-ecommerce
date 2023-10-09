<div>
    <div class="footer">
        <div class="footer-main-information">
            <div class="footer-navigation">
                <div class="footer-navigation__section">
                    <p class="footer-title">Dúvidas</p>
                    <ul class="footer-list">
                        <li><a href="{{ route('site.contact') }}">Contato</a></li>
                        <li><a href="{{ route('site.exchange') }}">Troca e Devolução</a></li>
                    </ul>
                </div>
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
                            @if(auth()->user()->isAdmin())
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
            </div>
            <div class="footer-images">
                <div>
                    <p class="footer-title">Loja Segura</p>
                    <ul class="footer-list__security">
                        <li><a href="https://www.ssls.com/" target="_blank"><img src="{{ asset('img/default-assets/rodape_comodo_icn.svg') }}" alt="Comodo certificado SSL"></a>
                        </li>
                        <li><a href="https://www.correios.com.br/" target="_blank"><img src="{{ asset('img/default-assets/rodape_correios_icn.svg') }}" alt="Correios"></a>
                        </li>
                        <li><a href="https://safebrowsing.google.com/" target="_blank"><img src="{{ asset('img/default-assets/rodape_google_icn.svg') }}" alt="Google Safe Browsing"></a>
                        </li>
                    </ul>
                </div>
                <div class="footer-images__colums">
                    <p class="footer-title">Formas de Pagamento</p>
                    <ul class="footer-list__payment">
                        <li><img src="{{ asset('img/default-assets/rodape_visa_icn.svg') }}" alt="Cartão Visa"></li>
                        <li><img src="{{ asset('img/default-assets/rodape_master_icn.svg') }}" alt="Cartão Mastercard"></li>
                        <li><img src="{{ asset('img/default-assets/rodape_americanexpress_icn.svg') }}" alt="American Express"></li>
                        <li><img src="{{ asset('img/default-assets/rodape_dinners_icn.svg') }}" alt="Dinners Club"></li>
                        <li><img src="{{ asset('img/default-assets/rodape_pagseguro_icn.svg') }}" alt="Pagseguro"></li>
                        <li><img src="{{ asset('img/default-assets/rodape_boleto_icn.svg') }}" alt="Boleto"></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-information">
            <div>
                <p class="footer-title">SAC</p>
                <p class="footer-list"><a href="https://api.whatsapp.com/send?phone=5519999669950" target="_blank">(19) 99966-9950</a> - <a href="mailto:jrss@kfezinho.com.br">jrss@kfezinho.com.br</a></p>
                <p class="footer-list">Horário de Atendimento: Segunda à Sabado das 08:00 às 19:00.</p>
                <p class="footer-title">KFEZINHO</p>
                <p class="footer-list">Razão Social/Nome: Kfezinho Comercio Virtual De Bebidas Ltda.</p>
                <p class="footer-list">CNPJ: 44.031.405/0001-30</p>
                <p class="footer-list">Endereço: Rua Francisco da Silva Leme, 201, Torre 1, 303</p>
                <p class="footer-list">CEP: 12916-593</p>
            </div>
        </div>
    </div>
    <div class="footer-copyright-line">
        <p class="copyright-line__text">© Copyright {{date("Y")}} <strong>KFEZINHO</strong> - Todos os Direitos Reservados</p>
        <a class="copyright-line__text" href="https://prideinnovations.com.br/" target="_blank" rel="noopner noreferrer"><img
                class="copyright-line__image" src="{{ asset('img/default-assets/innovations-white.svg') }}"
                alt="Logo da Pride Innovations, desenvolvedora da loja"></a>
    </div>
</div>
