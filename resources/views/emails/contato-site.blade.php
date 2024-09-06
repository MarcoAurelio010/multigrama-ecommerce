<div>
    @isset($name)
        <b>Nome</b>: {{ $name }} <br>
    @endisset
    @isset($email)
        <b>E-mail</b>: {{ $email }} <br>
    @endisset
    @isset($phone)
        <b>Telefone ou Celular</b>: {{ $phone }} <br>
    @endisset
    @isset($contact)
        <b>Forma de Contato</b>: {{ $contact }} <br>
    @endisset
    @isset($userMessage)
        <b>Mensagem</b>: {{ $userMessage }} <br>
    @endisset
</div>
