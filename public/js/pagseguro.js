document.addEventListener('DOMContentLoaded', () => {
    amount = $('#amount').val();
    amount = parseFloat(amount);
    // Futuramente alterar para pegar de seletor
    paymentMethod = "creditCard";

    $('#numCartao').on('keyup', numCartaoKeyUp);
    $("#formPagamento").on("submit", submitPaymentForm);

    initPayment();

}, false);

//Receber os dados do formulário, usando o evento "keyup" para receber sempre que tiver alguma alteração no campo do formulário
const numCartaoKeyUp = (event) => {
    var el = event.target;
    var numCartao = $(el).val();
    var qntNumero = numCartao.length;
    var form = $(el).closest('form');

    if (qntNumero <= 6) return false;

    //Instanciar a API do PagSeguro para validar o cartão
    PagSeguroDirectPayment.getBrand({
        cardBin: numCartao,
        success: function (retorno) {
            var imgBand = retorno.brand.name;
            $(form).find('.bandeira-cartao').html("<span class='payment_card_header_span bandeira-cartao'>" + imgBand + "</span><img src='https://stc.pagseguro.uol.com.br/public/img/payment-methods-flags/68x30/" + imgBand + ".png' class='payment_card_header_img'>");
            $(form).find('#bandeiraCartao').val(imgBand);
        },
        error: function (retorno) {
            $(form).find('.bandeira-cartao').empty();
        }
    });
};

var formElement;

//Recuperar o token do cartão de crédito
const submitPaymentForm = (event) => {
    event.preventDefault();
    formElement = event.target
    createCardToken()
};

// Inicia sessão de pagamento e obtem métodos de pagamento
const initPayment = () => {
    PagSeguroDirectPayment.setSessionId(sessionId);
};

const pay = () => {
    var dados = $(formElement).serialize();
    console.log(dados);
    console.log(urlPagseguroPayment);
    $.ajax({
        method: 'POST',
        url: urlPagseguroPayment,
        data: dados,
        dataType: 'json',
        success: function (retorna) {
            console.log("Sucesso " + JSON.stringify(retorna));
            $('#spinner').hide();
            if(retorna['erro']){
                $("#modalFalha").trigger("click");
            } else {
                $("#modalSucesso").trigger("click");
            }
        },
        error: function (retorna) {
            console.log("Erro" + JSON.stringify(retorna));
            $('#spinner').hide();
            $("#modalFalha").trigger("click");
        }
    });
};

// Recuperar o sender hash para gerar pagamento (em seguida chama função pay() )
function getSenderHash() {
    PagSeguroDirectPayment.onSenderHashReady((response) => {
        if(response.status == 'error') {
            console.log("Erro sender hash: " + response.message);
            $('#spinner').hide();
            return false;
        }
        var hash = response.senderHash;
        $(formElement).find("#hashCartao").val(hash);
        pay();
    });
};

// Cria token do cartão para gerar pagamento (em seguida chama função getSenderHash() )
const createCardToken = () => {
    //$(".dados_invalidos").hide();

    if (paymentMethod == "creditCard") {
        PagSeguroDirectPayment.createCardToken({
            cardNumber: $(formElement).find('#numCartao').val(), // Número do cartão de crédito
            brand: $(formElement).find('#bandeiraCartao').val(), // Bandeira do cartão
            cvv: $(formElement).find('#cvvCartao').val(), // CVV do cartão
            expirationMonth: $(formElement).find('#mesCartao').val(), // Mês da expiração do cartão
            expirationYear: "20" + $(formElement).find('#anoCartao').val(), // Ano da expiração do cartão, é necessário os 4 dígitos.
            success: function (retorno) {
                console.log('Card token created', retorno.card);
                $('#spinner').show();
                $(formElement).find('#tokenCartao').val(retorno.card.token);
                getSenderHash();
            },
            error: function (retorno) {
                // Callback para chamadas que falharam.
                console.error('Erro create card token: ',retorno);
                $(".dados_invalidos").show();
            },
            complete: function (retorno) {
                // Callback para todas chamadas.
            }
        });
    }
};