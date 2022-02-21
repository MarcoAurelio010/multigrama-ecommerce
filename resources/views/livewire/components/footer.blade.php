<div>
    <div class="footer">
        <div class="footer-main-information">
            <div class="footer-navigation">
                <div class="footer-navigation__section">
                    <p class="footer-title">Dúvidas</p>
                    <ul class="footer-list">
                        <li><a href="{{route('site.contact')}}">Contato</a></li>
                        <li><a href="#">Troca e Devolução</a></li>
                    </ul>
                </div>
                <div class="footer-navigation__section">
                    <p class="footer-title">Institucional</p>
                    <ul class="footer-list">
                        <li><a href="#">Quem Somos</a></li>
                        <li><a href="#">Termos e Condições</a></li>
                        <li><a href="#">Política de Privacidade</a></li>
                    </ul>
                </div>
                <div class="footer-navigation__section">
                    <p class="footer-title">Minha Conta</p>
                    <ul class="footer-list">
                        @if (Auth::check())
                        <form action="{{route('logout')}}" id='form-logout' method="POST">
                            @csrf
                            {{-- Botão precisa ser removido, apenas para uso temporário --}}
                            <li><a href="javascript:{}" onclick="document.getElementById('form-logout').submit();">Sair</a></li>
                        </form>
                            <li><a href="{{route('profile.data')}}">Minha Conta</a></li>
                            <li><a href="{{route('profile.orders')}}">Meus Pedidos</a></li>
                        @else
                            <li><a href="{{route('login')}}">Entrar</a></li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="footer-images">
                <div>
                    <p class="footer-title">Loja Segura</p>
                    <ul class="footer-list__security">
                        <li><a href="#"><img src="{{asset('img/default-assets/rodape_comodo_icn.svg')}}" alt=""></a></li>
                        <li><a href="#"><img src="{{asset('img/default-assets/rodape_correios_icn.svg')}}" alt=""></a></li>
                        <li><a href="#"><img src="{{asset('img/default-assets/rodape_google_icn.svg')}}" alt=""></a></li>
                    </ul>
                </div>
                <div class="footer-images__colums">
                    <p class="footer-title">Formas de Pagamento</p>
                    <ul class="footer-list__payment">
                        <li><img src="{{asset('img/default-assets/rodape_visa_icn.svg')}}" alt=""></li>
                        <li><img src="{{asset('img/default-assets/rodape_master_icn.svg')}}" alt=""></li>
                        <li><img src="{{asset('img/default-assets/rodape_americanexpress_icn.svg')}}" alt=""></li>
                        <li><img src="{{asset('img/default-assets/rodape_dinners_icn.svg')}}" alt=""></li>
                        <li><img src="{{asset('img/default-assets/rodape_pagseguro_icn.svg')}}" alt=""></li>
                        <li><img src="{{asset('img/default-assets/rodape_boleto_icn.svg')}}" alt=""></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-information">
            <div>
                <p class="footer-title">SAC</p>
                <p class="footer-list"><a href="https://api.whatsapp.com/send?phone=5511930433311" target="_blank">(11) 93043-3311</a> - <a href="mailto:contato@clixs.com.br">contato@clixs.com.br</a></p>
                <p class="footer-list">Horário de Atendimento: Segunda a sexta das 08:00 às 17:30h e aos sábados das 08:00 às 12:00h</p>
                <p class="footer-title">SNEAKERS</p>
                <p class="footer-list">Razão Social/Nome: Sneakers LTDA.</p>
                <p class="footer-list">CNPJ: 00.000.000/0001-00</p>
                <p class="footer-list">Endereço: Rua Lorem Ipsum, 001, Lorem Ipsum - Lorem Ipsum, SP</p>
                <p class="footer-list">CEP: 52.152-100</p>
            </div>
        </div>
    </div>
    <div class="footer-copyright-line">
        <p class="copyright-line__text">© Copyright 2021 <strong>SNEAKERS</strong> - Todos os Direitos Reservados</p>
        <a class="copyright-line__text" href="https://www.clixs.com.br/" target="_blank">Powered Byㅤ<img class="copyright-line__image" src="{{asset('img/default-assets/rodape_clix_icn.svg')}}" alt="Logo da Clixs, desenvolvedora da loja"></a>
    </div>
</div>
