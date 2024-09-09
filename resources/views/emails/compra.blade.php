<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml"
    xmlns:o="urn:schemas-microsoft-com:office:office">

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/line-awesome/1.3.0/line-awesome/css/line-awesome.min.css"
        integrity="sha512-vebUliqxrVkBy3gucMhClmyQP9On/HAWQdKDXRaAlb/FKuTbxkjPKUyqVOxAcGwFDka79eTF+YXwfke1h3/wfg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <meta charset="utf-8"> <!-- utf-8 works for most cases -->
    <meta name="viewport" content="width=device-width"> <!-- Forcing initial-scale shouldnt be necessary -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge"> <!-- Use the latest (edge) version of IE rendering engine -->
    <meta name="x-apple-disable-message-reformatting"> <!-- Disable auto-scale in iOS 10 Mail entirely -->
    <meta name="format-detection" content="telephone=no,address=no,email=no,date=no,url=no">
    <!-- Tell iOS not to automatically link certain text strings. -->
    <title>Compra realizada!</title> <!-- The title tag shows in email notifications, like Android 4.4. -->
    <style>
        /* What it does: Remove spaces around the email design added by some email clients. */
        /* Beware: It can remove the padding / margin and add a background color to the compose a reply window. */
        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
            height: 100% !important;
            width: 100% !important;
            background-color: #F4F6F8;
        }

        /* What it does: Stops email clients resizing small text. */
        * {
            -ms-text-size-adjust: 100%;
            -webkit-text-size-adjust: 100%;
        }

        /* What it does: Centers email on Android 4.4 */
        div[style*="margin: 16px 0"] {
            margin: 0 !important;
        }

        /* What it does: Stops Outlook from adding extra spacing to tables. */
        table,
        td {
            mso-table-lspace: 0pt !important;
            mso-table-rspace: 0pt !important;
        }

        /* What it does: Fixes webkit padding issue. */
        table {
            background-color: #fff;
            border-spacing: 0 !important;
            border-collapse: collapse !important;
            table-layout: fixed !important;
            margin: 0 auto !important;
        }

        table#titulo {
            background-color: black;
            border-spacing: 0 !important;
            border-collapse: collapse !important;
            table-layout: fixed !important;
            margin: 0 auto !important;
        }

        /* What it does: Uses a better rendering method when resizing images in IE. */
        img {
            -ms-interpolation-mode: bicubic;
        }

        /* What it does: Prevents Gmail from displaying a download button on large, non-linked images. */
        .a6S {
            display: none !important;
            opacity: 0.01 !important;
        }

        /* What it does: Prevents Gmail from changing the text color in conversation threads. */
        .im {
            color: inherit !important;
        }

        /* If the above doesnt work, add a .g-img class to any image in question. */
        img.g-img+div {
            display: none !important;
        }

        /* What it does: Removes right gutter in Gmail iOS app: https://github.com/TedGoas/Cerberus/issues/89  */
        /* Create one of these media queries for each additional viewport size youd like to fix */

        /* iPhone 4, 4S, 5, 5S, 5C, and 5SE */
        @media only screen and (min-device-width: 320px) and (max-device-width: 374px) {
            u~div .email-container {
                min-width: 320px !important;
            }
        }

        /* iPhone 6, 6S, 7, 8, and X */
        @media only screen and (min-device-width: 375px) and (max-device-width: 413px) {
            u~div .email-container {
                min-width: 375px !important;
            }
        }

        /* iPhone 6+, 7+, and 8+ */
        @media only screen and (min-device-width: 414px) {
            u~div .email-container {
                min-width: 414px !important;
            }
        }
    </style>

    <!-- What it does: Makes background images in 72ppi Outlook render at correct size. -->
    <!--[if gte mso 9]>
    <xml>
    <o:OfficeDocumentSettings>
    <o:AllowPNG/>
    <o:PixelsPerInch>96</o:PixelsPerInch>
    </o:OfficeDocumentSettings>
    </xml>
    <![endif]-->
    <!-- CSS Reset : END -->

    <!-- Progressive Enhancements : BEGIN -->
    <style>
        /* Media Queries */
        @media screen and (max-width: 600px) {

            /* What it does: Adjust typography on small screens to improve readability */
            .email-container p {
                font-size: 15px !important;
            }

        }
    </style>
</head>

<body width="100%" style="margin: 0; padding: 0 !important; mso-line-height-rule: exactly;">
    <center style="width: 100%;">
        <!-- Create white space after the desired preview text so email clients don’t pull other distracting text into the inbox preview. Extend as necessary. -->
        <!-- Preview Text Spacing Hack : BEGIN -->
        <div
            style="display: none; font-size: 1px; line-height: 1px; max-height: 0px; max-width: 0px; opacity: 0; overflow: hidden; mso-hide: all;">
            &zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;
        </div>
        <!-- Preview Text Spacing Hack : END -->

        <!-- Email Body : BEGIN -->
        <table id="titulo" role="presentation" cellspacing="0" cellpadding="0" border="0" width="650px"
            style="margin-top: 40px !important;" class="email-container">
            <tr>
                <td style="padding: 10px 20px;" 
align="center" colspan="2">
                    <img src="{{ asset('img/multigrama/header_logo.png') }}"
                        style="object-fit: cover;max-width:120px;padding:10px 0px;" alt="Multigrama">
                </td>
            </tr>

        </table>

        <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="650px"
            class="email-container">
            <tr>
                <td style="padding: 40px 30px 20px 40px; font-family: 'Montserrat'; line-height: 20px; color: #1D1D1D; font-size: 24px; font-weight: bold;"
                    colspan="4">
                    Olá, {{ $order->cliente->nome }}<br>
                </td>
            </tr>
            <tr>
                <td style="padding: 10px 30px 10px 40px; font-family: 'Montserrat'; line-height: 20px; color: #1D1D1D; font-size: 16px; font-weight: bold;"
                    colspan="4">
                    Agradecemos sua compra!<br>
                </td>
            </tr>
            <tr>
                <td style="padding: 20px 30px 10px 40px; font-family: 'Montserrat'; line-height: 27px; color: #1D1D1D; font-size: 16px; font-weight: normal;"
                    colspan="4">
                    Veja abaixo todos os detalhes de sua compra.
                    Caso você tenha alguma dúvida entre em contato conosco,
                    atráves do link Fale Conosco (Contato), em nossa loja.<br>
                </td>
            </tr>
            <tr>
                <td style="padding: 20px 30px 10px 40px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 16px; font-weight: normal;"
                    colspan="4">
                    <b>Mutligrama</b><br>
                    Data da compra: <b>{{ Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}</b><br>
                    Cód.Pedido: <b>{{ $order->id }}</b><br>
                    Sempre que entrar em contato conosco. Utilize este código para identificar seu pedido.<br>
                </td>
            </tr>
            <tr>
                <td style="padding: 20px 30px 10px 40px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 16px; font-weight: normal;"
                    colspan="4">
                    <span><i class="las la-map-marker" style="font-size: 20px;"></i></span>
                    <span style="margin-left: 5px;"><b>Dados da Entrega:</b></span><br>
                    <b>Nome:</b> {{ $order->cliente->nome }}<br>
                    @php
                        $endEntrega = $order->cliente->enderecoEntrega();
                    @endphp
                    <b>Endereço:</b> {{ $endEntrega->endereco ?? '-' }}, nº {{ $endEntrega->numero ?? '-' }} -
                    Bairro:
                    {{ $endEntrega->bairro ?? '-' }}<br>
                    <b>Bairro:</b> {{ $endEntrega->bairro ?? '-' }}<br>
                    <b>Cidade:</b> {{ $endEntrega->cidade ?? '-' }}<br>
                    <b>Cep: </b>{{ $endEntrega->cep ?? '-' }}<br>

                </td>
            </tr>
            <tr>
                <td style="padding: 20px 30px 10px 40px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 15px; font-weight: bold;"
                    colspan="4">
                    Email: <a href="mailto:vendas@multigramadecor.com.br"
                        style="color: #1D1D1D; font-weight: bold; text-decoration: none;">vendas@multigramadecor.com.br</a><br>
                    Telefone: Central de Atendimento ao Cliente:
                </td>
            </tr>
            <tr>
                <td style="padding: 20px 30px 10px 40px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 16px; font-weight: normal;"
                    colspan="4">
                    <b><a href="tel:+5519999669950" style="color:#000000;text-decoration:none;">(19) 99966-9950</a></b>
                </td>
            </tr>

            <tr>
                <td style="padding: 20px 30px 10px 40px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 16px; font-weight: bold;"
                    colspan="4">
                    Detalhes da sua compra
                </td>
            </tr>
        </table>

        <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="650px"
            class="email-container">
            <tr style="background-color: #E3E3E3; padding: 0 20px;">
                <th style="border-left:40px solid white;padding: 0px 70px 0px 0px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 12px; font-weight: bold;"
                    colspan="2">
                    <i class="las la-shopping-bag"
                        style="font-size: 20px;vertical-align:middle;padding:0px 0px 2px 0px"></i>
                    <span style=" margin-left: 5px;vertical-align:middle;">PRODUTOS</span>
                </th>
                <th style="padding: 10px 20px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 12px; font-weight: bold;"
                    colspan="2">
                </th>
                <th
                    style="padding: 10px 20px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 12px; font-weight: bold; text-align: center;">
                    QTD.
                </th>
                <th
                    style="border-right:40px solid white;padding: 10px 20px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 12px; font-weight: bold; text-align: center;">
                    TOTAL
                </th>
            </tr>
            @foreach ($order->pedido_produtos as $product)
                <tr style="background-color: #E3E3E3; padding: 0 20px;">
                    <td style="border-left:40px solid white;font-family: 'Montserrat';color: #1D1D1D;font-size: 12px;font-weight: normal;"
                        colspan="1">
                        @if (isset($product->produto_combinado->imagens[0]))
                            <img src="{{ asset('img/uploads/products/' . $product->produto_combinado->imagens[0]->source) }}"
                                alt="Imagem em miniatura do produto" height="65"
                                width="65"style="padding-bottom:13px;height: 65px;width: 65px;object-fit: cover;display: block;margin: 0 auto 0 10px;">
                        @elseif(isset($product->produto->imagens[0]))
                            <img src="{{ asset('img/uploads/products/' . $product->produto->imagens[0]->source) }}"
                                alt="Imagem em miniatura do produto" height="65" width="65"
                                style="padding-bottom:13px;height: 65px;width: 65px;object-fit: cover;display: block;margin: 0 auto 0 10px;">
                        @else
                            <img src="{{ asset('img/uploads/products/produto_placeholder.jpg') }}"
                                alt="Imagem em miniatura do produto" height="65"
                                width="65"style="padding-bottom:13px;height: 65px;width: 65px;object-fit: cover;display: block;margin: 0 auto 0 10px;">
                        @endif
                    </td>
                    <td style=" font-family: 'Montserrat'; line-height: 15px; color: #1D1D1D; font-size: 12px; font-weight: normal;"
                        colspan="3">
                        <span
                            style="padding-top: 0px; margin:auto 0 auto 7px;display:block;"><b>{{ $product->produto_combinado->nome ?? '-' }}</b>
                            -
                            {{ strlen($product->produto_combinado->detalhes) > 50 ? substr($product->produto_combinado->detalhes, 0, 50) . '...' : $product->produto_combinado->detalhes }}</span><br>
                    </td>
                    <td
                        style="padding: 10px 20px 15px 20px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 12px; font-weight: bold; text-align: center;">
                        {{ $product->quantidade }}
                    </td>
                    <td
                        style="border-right:40px solid white;padding: 10px 20px 15px 20px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 12px; font-weight: bold; text-align: center;">
                        R${{ number_format($product->quantidade * $product->produto_combinado->preco, 2) }}
                    </td>
                </tr>
            @endforeach
        </table>

        <!-- Linha Branca -->
        <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="650px"
            height="40px" class="email-container">
            <tr></tr>
        </table>
        <!-- Fim da Linha Branca -->

        <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="650px"
            class="email-container">
            <tr style="background-color: #E3E3E3; padding: 0 20px;">
                <th style="border-left:40px solid white;padding: 0px 150px 22px 0px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 12px; font-weight: bold;"
                    colspan="2">
                    <i class="las la-credit-card"
                        style="font-size: 20px;vertical-align:middle;padding:0px 0px 2px 0px;"></i>
                    <span style="margin-left: 5px;vertical-align:middle;">PAGAMENTO</span>
                </th>
                <th
                    style="padding: 20px 20px 25px 20px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 12px; font-weight: bold; text-align: center;">

                </th>
                <th
                    style="border-right:40px solid white;padding: 20px 20px 25px 20px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 12px; font-weight: bold; text-align: center;">
                    TOTAL
                </th>
            </tr>
            <tr style="background-color: #E3E3E3; padding: 0 20px;">
                <td style="border-left:40px solid white;padding: 10px 0px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 12px; font-weight: normal;"
                    colspan="2">
                    <span style="margin-left: 10px;"><b>Forma de pagamento:
                        </b>{{ $order->pagamento->metodoPagamento() }}</span>
                </td>
                <td
                    style="padding: 20px 20px 25px 20pxr; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 12px; font-weight: bold; text-align: center;">
                    @if ($order->pagamento->metodo_pagamento === App\Models\Pagamentos::METHOD_CREDIT_CARD)
                        <i class="las la-credit-card"
                            style="font-size: 17px;vertical-align:middle;padding:0px 0px 1px 0px;"></i>
                        <span>{{ strtoupper($order->pagamento->bandeira) }}</span>
                    @endif
                </td>
                <td
                    style="border-right:40px solid white;padding: 0px 20px 0px 20px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 12px; font-weight: bold; text-align: center;">
                    {{ $order->pagamento->parcelas . 'x de ' . formatPrice($order->pagamento->valor / $order->pagamento->parcelas) }}
                </td>
            </tr>
        </table>

        @if ($order->pagamento->metodo_pagamento !== App\Models\Pagamentos::METHOD_CREDIT_CARD && filled($order->pagamento->link_pagamento))
            <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0"
                width="650px" class="email-container">

                <tr>
                    <td style="padding: 20px 40px; font-family: 'Montserrat'; line-height: 25px; color: #1D1D1D; font-size: 15px; font-weight: normal;"
                        colspan="4">
                        Acesse o link para o pagamento da sua fatura:
                        <a href="{{ $order->pagamento->link_pagamento }}" target="_blank"
                            rel="noopener noreferrer">
                            Clique aqui
                        </a><br>
                    </td>
                </tr>
            </table>
        @endif

        <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="650px"
            class="email-container">
            <td style="padding: 20px 30px 40px 40px; font-family: 'Montserrat'; line-height: 27px; color: #1D1D1D; font-size: 15px; font-weight: normal;"
                colspan="4">
                Quaisquer dúvidas, contate-nos pelo email<br>
                <a href="mailto:vendas@multigramadecor.com.br"
                    style="color: #1D1D1D; font-weight: bold; text-decoration: none;">vendas@multigramadecor.com.br</a>, pelo
                telefone/whatsapp:<br>
                <b><a href="tel:+5519999669950" style="color:#000000;text-decoration:none;">(19) 99966-9950</a></b>.
                Horário de Atendimento: Segunda a sábado das<br>
                10h às 22h e Domingo e Feriados das 13h às 20h.<br>
            </td>
        </table>

        <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="650px"
            class="email-container">
            <tr style="border-top: 2px solid rgba(0, 0, 2, 0.06); background-color: #000000;">
                <td colspan="6"
                    style="padding:20px 20px 20px;text-align: center; font-size: 16px;font-family: 'Montserrat';">
                    <p style="text-align: center; color: #fff; margin-top: 12px; margin-bottom:12px">
                        Agradecemos a preferência! <b>Equipe Multigrama</b>
                    </p>
                </td>
            </tr>
        </table>
    </center>
</body>

</html>
