<div class="contact">
    <div class="contact-background">
        <div class="container">
            <div class="contact-row row d-flex align-items-center">
                <div class="col-lg-4 contact-text">
                    <h1>Fale conosco</h1>
                    <p>
                        Preencha as informações corretas, com isso podemos planejar todo seu projeto e fornecer os
                        melhor produtos com os melhores preços.
                    </p>
                    <a href="https://api.whatsapp.com/send/?phone=5511981359366" target="_blank"
                        class="contact-social-media"><i class="lab la-whatsapp mr-2"></i>(11) 98135-9366</a>
                </div>
                <form class="col-lg-8" wire:submit.prevent="contactFormSubmit">
                    <div class="row">
                        <div class="col-md-6 py-lg-0 py-2">
                            <label for="nome">Nome Completo*</label>
                            <input type="text" name="nome" id="nome" class="form-control"
                                value="{{ !empty(auth()->user()->nome) ? auth()->user()->nome : '' }}"
                                placeholder="Nome Completo" required wire:model.lazy='name'>
                        </div>
                        <div class="col-md-6 py-lg-0 py-2">
                            <label for="email">E-mail*</label>
                            <input type="text" name="email" id="email" class="form-control"
                                value="{{ !empty(auth()->user()->email) ? auth()->user()->email : '' }}"
                                placeholder="E-mail" required wire:model.lazy='email'>
                        </div>
                    </div>
                    <div class="row py-lg-4 py-1">
                        <div class="col-md-6 py-lg-0 py-2">
                            <label for="telefone">Telefone ou Celular*</label>
                            <input type="text" name="telefone" id="telefone" class="form-control phone_with_ddd"
                                value="{{ !empty(auth()->user()->telefone) ? auth()->user()->telefone : '' }}"
                                placeholder="Telefone ou Celular" required wire:model.lazy='phone'>
                        </div>
                        <div class="col-md-6 py-lg-0 py-2">
                            <label for="contato">Qual é a melhor forma de contato?</label>
                            <select name="contato" id="contato" class="form-control" wire:model='contact'>
                                <option value="" selected disabled>Escolher</option>
                                <option value="E-Mail">E-Mail</option>
                                <option value="WhatsApp">WhatsApp</option>
                                <option value="Telefone">Telefone</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 py-lg-0 py-2">
                            <label for="userMessage">O que você precisa?</label>
                            <textarea name="userMessage" id="userMessage" class="form-control" placeholder="Digite sua mensagem aqui"
                                wire:model.lazy='userMessage'></textarea>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <small class="font-weight-bold">*Campos obrigatórios</small>
                        <button type="submit">Enviar</button>
                    </div>
                </form>
            </div>
        </div>

        <section class="about-social-media">
            <h3 class="title">
                SIGA-NOS E <span>SAIBA MAIS</span>
            </h3>

            <div class="social-media-wrapper">
                <a href="https://www.instagram.com/multigramasintetica/" target="_blank" rel="noopener noreferrer">
                    <img src="{{ asset('img/multigrama/socialmedia_insta.svg') }}" alt="">
                </a>

                <a href="https://www.facebook.com/multigramasintetica/" target="_blank" rel="noopener noreferrer">
                    <img src="{{ asset('img/multigrama/socialmedia_face.svg') }}" alt="">
                </a>

                <a href="https://www.youtube.com/watch?v=mRC78MogErc" target="_blank" rel="noopener noreferrer">
                    <img src="{{ asset('img/multigrama/socialmedia_youtube.svg') }}" alt="">
                </a>
            </div>
        </section>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="confirmation" tabindex="-1" role="dialog" aria-labelledby="confirmationLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationLabel"></h5>
                    <button type="button" data-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <span>Obrigado! </span>
                    Responderemos seu contato em breve.
                </div>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('showModal', event => {
            $('#confirmation').modal('show');
        });
    </script>
</div>
