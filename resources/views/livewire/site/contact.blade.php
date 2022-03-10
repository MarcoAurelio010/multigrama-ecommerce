<div class="contact">
    <div class="contact-background">
        <div class="container">
            <div class="contact-row row d-flex align-items-center">
                <div class="col-lg-4 contact-text">
                    <h1>Fale conosco, ficaremos felizes em te responder</h1>
                    <p>Preencha o formulário e entraremos em contato com você.</p>
                    <a href="tel:(00) 94968-7182" target="_blank" class="contact-social-media"><i class="lab la-whatsapp mr-2"></i> (00) 94968-7182</a>
                    <div class="d-flex mb-5">
                        <a href="https://instagram.com" target="_blank" class="contact-social-media alt"><i class="lab la-instagram"></i></a>
                        <a href="https://facebook.com" target="_blank" class="contact-social-media alt"><i class="lab la-facebook-f"></i></a>
                    </div>
                </div>
                <form class="col-lg-8" wire:submit.prevent="send">
                    <div class="row">
                        <div class="col-md-6 py-2 py-lg-0">
                            <label for="nome">Nome Completo*</label>
                            <input type="text" name="nome" id="nome" class="form-control" value="{{!empty(auth()->user()->nome) ? auth()->user()->nome : ''}}" placeholder="Nome Completo" required wire:model.lazy='name'>
                        </div>
                        <div class="col-md-6 py-2 py-lg-0">
                            <label for="email">E-mail*</label>
                            <input type="text" name="email" id="email" class="form-control" value="{{!empty(auth()->user()->email) ? auth()->user()->email : ''}}" placeholder="E-mail" required wire:model.lazy='email'>
                        </div>
                    </div>
                    <div class="row py-1 py-lg-4">
                        <div class="col-md-6 py-2 py-lg-0">
                            <label for="telefone">Telefone ou Celular*</label>
                            <input type="text" name="telefone" id="telefone" class="form-control phone_with_ddd" value="{{!empty(auth()->user()->telefone) ? auth()->user()->telefone : ''}}" placeholder="Telefone ou Celular" required wire:model.lazy='phone'>
                        </div>
                        <div class="col-md-6 py-2 py-lg-0">
                            <label for="contato">Qual é a melhor forma de contato?</label>
                            <select name="contato" id="contato" class="form-control" wire:model='contact' required>
                                <option value="" selected disabled>Escolher</option>
                                <option value="E-Mail">E-Mail</option>
                                <option value="WhatsApp">WhatsApp</option>
                                <option value="Telefone">Telefone</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 py-2 py-lg-0">
                            <label for="message">O que você precisa?</label>
                            <textarea name="message" id="message" class="form-control" placeholder="Digite sua mensagem aqui" wire:model.lazy='message' required></textarea>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <small class="font-weight-bold">*Campos obrigatórios</small>
                        <button type="submit">Enviar</button>
                    </div>
                </form>
            </div>
        </div>
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d20785.826354681867!2d-46.539002575420156!3d-22.933660079655613!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ceca274e5d3b7f%3A0x699c8ac67740ac3!2sUni%C3%A3o%20Supermercado%20Bragan%C3%A7a%20Paulista%2011!5e0!3m2!1spt-BR!2sbr!4v1644525911743!5m2!1spt-BR!2sbr" width="1920" height="550" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="confirmation" tabindex="-1" role="dialog" aria-labelledby="confirmationLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationLabel"></h5>
                    <button type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Obrigado! Responderemos seu contato em breve.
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
