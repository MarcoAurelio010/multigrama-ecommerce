<?php

namespace App\Http\Livewire\Site;

use App\Models\Enderecos;
use App\Models\Pagamentos;
use App\Models\Pedidos;
use App\Models\User;
use App\Services\FreteService;
use App\Services\EnderecoService;
use App\Services\PagamentoService;
use App\Services\PagSeguroService;
use App\Services\PedidoService;
use App\Services\ProdutoCombinadoService;
use App\Services\ProdutoPedidoService;
use App\Services\UserService;
use App\Services\ViacepService;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class Checkout extends Component
{
    public User $user;

    public Enderecos $billingAddress;

    public Enderecos $deliveryAddress;

    public array $optionShipping = [];

    public array $products = [];

    public float $subTotal = 0;

    public ?array $shippingSelected = null;

    public ?string $methodShippingSelected = null;

    public float $valueTotal = 0;

    public bool $sameBillingAddress = true;

    protected $listeners = [
        'updateItemsCart' => 'checkHasProductCart',
        'changeInstallments',
    ];

    /** @var ViacepService */
    protected $zipService;

    /** @var EnderecoService */
    protected $addressService;

    /** @var FreteService */
    protected $freteService;

    /** @var ProdutoCombinadoService */
    protected $productCombinedService;

    /** @var PedidoService */
    protected $orderService;

    /** @var ProdutoPedidoService */
    protected $productOrderService;

    /** @var PagSeguroService */
    protected $pagseguroService;

    /** @var PagamentoService */
    protected $paymentService;

    /** @var UserService */
    protected $userService;

    // ------- PAYMENT ---------

    public array $optionsEft = [];

    public array $optionsInstallments = [];

    public $bankEft = null;

    public $sessionId;

    public $urlPayment;

    public ?string $methodPayment = null;

    public ?string $hashPayment = null;

    public ?string $brandCreditCard = null;
    public $numberCard = null;
    public $nameCard = null;
    public $documentIdCard = null;
    public $expirationMonthCard = null;
    public $expirationYearCard = null;
    public $cvv = null;
    public $tokenCreditCard = null;
    public $installmentSelected = null;
    public $installmentAmount = null;

    public $pagseguroPublicKey = '';
    public $METHOD_CREDIT_CARD = Pagamentos::METHOD_CREDIT_CARD;
    public $METHOD_BOLETO = Pagamentos::METHOD_BANK_SLIP;

    public function __construct()
    {
        parent::__construct();
        $this->zipService = app()->make(ViacepService::class);
        $this->addressService = app()->make(EnderecoService::class);
        $this->freteService = app()->make(FreteService::class);
        $this->productCombinedService = app()->make(ProdutoCombinadoService::class);
        $this->orderService = app()->make(PedidoService::class);
        $this->productOrderService = app()->make(ProdutoPedidoService::class);
        $this->pagseguroService = app()->make(PagSeguroService::class);
        $this->paymentService = app()->make(PagamentoService::class);
        $this->userService = app()->make(UserService::class);
    }

    protected $messages = [
        // Delivery address messages
        'billingAddress.cep.required' => 'Insira um CEP válido.',
        'billingAddress.endereco.required' => 'Insira uma rua válida.',
        'billingAddress.numero.required' => 'Insira um número válido.',
        'billingAddress.bairro.required' => 'Insira um bairro válido.',
        'billingAddress.cidade.required' => 'Insira uma cidade válida',
        'billingAddress.estado.required' => 'Insira um estado válido.',

        // Billing address messages
        'deliveryAddress.cep.required' => 'Insira um CEP válido.',
        'deliveryAddress.endereco.required' => 'Insira uma rua válida.',
        'deliveryAddress.numero.required' => 'Insira um número válido.',
        'deliveryAddress.bairro.required' => 'Insira um bairro válido.',
        'deliveryAddress.cidade.required' => 'Insira uma cidade válida',
        'deliveryAddress.estado.required' => 'Insira um estado válido.',

        // User messages
        'user.nome.required' => 'Insira um nome válido.',
        'user.nome.full_name' => 'Insira nome e sobrenome.',
        'user.nascimento.required' => 'Insira uma data de nascimento válida.',
        'user.cpf.required' => 'Insira um CPF válido.',
        'user.cpf.cpf_valid' => 'Insira um CPF válido.',
        'user.telefone.required' => 'Insira um telefone válido.',

        // Payment
        'methodShippingSelected.required' => 'Escolha uma forma de entrega.',
        'methodPayment.required' => 'Escolha uma forma de pagamento.',

        // Credit cart
        'installmentSelected.required' => 'Selecione uma opção de parcelamento.',
        'installmentAmount.required' => 'Selecione uma opção de parcelamento.',
        'tokenCreditCard.required' => 'Houve um problema com o cartão de crédito, verifique os dados e tente novamente.',
        'cvv.required' => 'Insíra um código de segurança do cartão de crédito válido.',
        'expirationYearCard.required' => 'Insíra um ano de vencimento do cartão de crédito válido.',
        'expirationMonthCard.required' => 'Insíra um mês de vencimento do cartão de crédito válido.',
        'documentIdCard.required' => 'Insíra CPF válido para o cartão de crédito.',
        'documentIdCard.cpf_valid' => 'Insíra CPF válido para o cartão de crédito.',
        'nameCard.required' => 'Insíra nome válido para o cartão de crédito.',
        'nameCard.full_name' => 'Insíra nome e sobrenome para o cartão de crédito.',
        'numberCard.required' => 'Insíra um número de cartão de crédito válido.',
        'brandCreditCard.required' => 'Insíra um cartão de crédito válido.',

        // Debit online
        'bankEft.required' => 'Selecione um banco para pagamento online.'
    ];

    public function rules()
    {
        return [
            // User rules
            'user.nome' => 'required|full_name',
            'user.nascimento' => 'required',
            'user.cpf' => 'required|cpf_valid',
            'user.telefone' => 'required',

            // Billing address rules
            'billingAddress.cep' => 'required',
            'billingAddress.endereco' => 'required',
            'billingAddress.numero' => 'required',
            'billingAddress.bairro' => 'required',
            'billingAddress.cidade' => 'required',
            'billingAddress.estado' => 'required',
            'billingAddress.complemento' => 'sometimes',

            // Delivery address rules
            'deliveryAddress.cep' => 'required',
            'deliveryAddress.endereco' => 'required',
            'deliveryAddress.numero' => 'required',
            'deliveryAddress.bairro' => 'required',
            'deliveryAddress.cidade' => 'required',
            'deliveryAddress.estado' => 'required',
            'deliveryAddress.complemento' => 'sometimes',

            // Payment
            'methodShippingSelected' => 'required',
            'methodPayment' => 'required',

            // Credit card rules
            // 'brandCreditCard' => Rule::requiredIf($this->methodPayment === Pagamentos::METHOD_CREDIT_CARD),
            'numberCard' => Rule::requiredIf($this->methodPayment === Pagamentos::METHOD_CREDIT_CARD),
            'nameCard' => [
                Rule::requiredIf($this->methodPayment === Pagamentos::METHOD_CREDIT_CARD),
                Rule::when($this->methodPayment === Pagamentos::METHOD_CREDIT_CARD, 'full_name')
            ],
            'documentIdCard' => [
                Rule::requiredIf($this->methodPayment === Pagamentos::METHOD_CREDIT_CARD),
                Rule::when($this->methodPayment === Pagamentos::METHOD_CREDIT_CARD, 'cpf_valid')
            ],
            'expirationMonthCard' => Rule::requiredIf($this->methodPayment === Pagamentos::METHOD_CREDIT_CARD),
            'expirationYearCard' => Rule::requiredIf($this->methodPayment === Pagamentos::METHOD_CREDIT_CARD),
            'cvv' => Rule::requiredIf($this->methodPayment === Pagamentos::METHOD_CREDIT_CARD),
            'tokenCreditCard' => Rule::requiredIf($this->methodPayment === Pagamentos::METHOD_CREDIT_CARD),
            // 'installmentSelected' => Rule::requiredIf($this->methodPayment === Pagamentos::METHOD_CREDIT_CARD),
            // 'installmentAmount' => Rule::requiredIf($this->methodPayment === Pagamentos::METHOD_CREDIT_CARD),

            // Debit online rules
            'bankEft' => Rule::requiredIf($this->methodPayment === Pagamentos::METHOD_ONLINE_DEBIT),
        ];
    }

    public function mount()
    {
        $this->checkHasProductCart();

        /*   $response = $this->pagseguroService->getSessionToken();

        if ($response === 'erro') {
            return redirect()->route('site.index', ['error' => 'Enfrentamos instabilidade no sistema de pagamentos, tente novamente em alguns instantes.']);
        }
        $this->sessionId = $response;
        $this->urlPayment = $this->pagseguroService->getDirectPaymentUrl(); */
        $this->pagseguroPublicKey = config('pagseguro.public_key');
        $this->user = Auth::user();
        $address = $this->addressService->where('id_cliente', '=', $this->user->id);
        if (count($address) > 0) {
            $address->map(function ($item, $key) {
                if ($item->tipo === Enderecos::BILLING_ADDRESS) {
                    $this->billingAddress = $item;
                }
                if ($item->tipo === Enderecos::DELIVERY_ADDRESS) {
                    $this->deliveryAddress = $item;
                }
            });
        } else {
            $this->billingAddress = $this->addressService->new();
            $this->deliveryAddress = $this->addressService->new();
        }
        $this->copyAddress($this->sameBillingAddress);
    }

    public function render()
    {
        $this->generateShipping();
        $this->calculateValueTotal();
        return view('livewire..site.checkout');
    }

    /** Quando atualiza as opções de parcelamento, preenche a variavel */
    public function changeInstallments($value)
    {
        /* if ($this->brandCreditCard) {
            $this->optionsInstallments = $value[$this->brandCreditCard];
            $this->installmentAmount = null;
            $this->installmentSelected = null;
        } */
    }

    /** Quando é atualizado a parcela escolhida ele preenche o valor por parcela */
    public function updatedInstallmentSelected($value)
    {
        if ($value) {
            $value--;
            $this->installmentAmount = $this->optionsInstallments[$value]['installmentAmount'];
        }
    }

    /** verifica se tem mais de 6 digitos para verificar a bandeira do cartão */
    public function updatedNumberCard($value)
    {
        if (strlen($value) > 6) {
            $this->dispatchBrowserEvent('getBrandCard', $value);
        }
    }

    /** Após atualizar bandeira ele envia o evento para atualizar o parcelamento */
    /* public function updatingBrandCreditCard($value)
    {
        if ($this->brandCreditCard !== $value) {
            $this->brandCreditCard = $value;
            $this->dispatchBrowserEvent('calculateInstallments', $value);
        }
    } */

    /** Calcula o valor total da compra */
    public function calculateValueTotal()
    {
        if (filled($this->shippingSelected) && filled($this->methodShippingSelected)) {
            $this->updatedMethodShippingSelected($this->methodShippingSelected);
        }

        if (session()->has('products')) {
            $this->products = session()->get('products');
        }
        if (session()->has('value_total_products')) {
            $this->subTotal = session()->get('value_total_products');
        }
        $value = ($this->shippingSelected['value'] ?? 0) + $this->subTotal;

        if ($this->valueTotal !== $value) {
            $this->valueTotal = $value;
            $this->dispatchBrowserEvent('getBanksEft');
            $this->bankEft = null;
            if ($this->brandCreditCard) {
                $this->dispatchBrowserEvent('updatedValueTotal', $this->brandCreditCard);
            }
        }
    }

    /** Preenche o endereço com o CEP */
    public function updatedBillingAddressCep($value)
    {
        try {
            $address = $this->zipService->getAddress($value);
            if (array_key_exists('error', $address ?? []) || $address === null) {
                throw new Exception($address['error'] ?? 'Não foi possível consultar este CEP.', 1);
            }
            $this->billingAddress->endereco = $this->sameBillingAddress ? $this->deliveryAddress->endereco = $address['logradouro'] : $address['logradouro'];
            $this->billingAddress->complemento = $this->sameBillingAddress ? $this->deliveryAddress->complemento = $address['complemento'] : $address['complemento'];
            $this->billingAddress->bairro = $this->sameBillingAddress ? $this->deliveryAddress->bairro = $address['bairro'] : $address['bairro'];
            $this->billingAddress->cidade = $this->sameBillingAddress ? $this->deliveryAddress->cidade = $address['localidade'] : $address['localidade'];
            $this->billingAddress->estado = $this->sameBillingAddress ? $this->deliveryAddress->estado = $address['uf'] : $address['uf'];
            $this->resetErrorBag('billingAddress.cep');
        } catch (Exception $e) {
            $this->addError('billingAddress.cep', $e->getMessage());
        }
    }

    /** Preenche o endereço com o CEP */
    public function updatedDeliveryAddressCep($value)
    {
        try {
            $address = $this->zipService->getAddress($value);
            if (array_key_exists('error', $address ?? []) || $address === null) {
                throw new Exception($address['error'] ?? 'Não foi possível consultar este CEP.', 1);
            }
            $this->deliveryAddress->endereco = $address['logradouro'];
            $this->deliveryAddress->complemento = $address['complemento'];
            $this->deliveryAddress->bairro = $address['bairro'];
            $this->deliveryAddress->cidade = $address['localidade'];
            $this->deliveryAddress->estado = $address['uf'];
            $this->resetErrorBag('deliveryAddress.cep');
        } catch (Exception $e) {
            $this->addError('deliveryAddress.cep', $e->getMessage());
        }
    }

    /** Se ativado ele copiará o endereço de cobrança para entrega */
    public function updatedSameBillingAddress($value)
    {
        $this->copyAddress($value);
        if (blank($this->deliveryAddress->cep)) {
            $this->optionShipping = [];
        }
    }

    /** Faz a cópia do endereço de cobraça pra entrega se ativado
     *  Se desativado irá busca se tem um endereço ou criar um novo
     */
    public function copyAddress(bool $value)
    {
        if ($value === true) {
            $this->deliveryAddress->cep = $this->billingAddress->cep;
            $this->deliveryAddress->endereco = $this->billingAddress->endereco;
            $this->deliveryAddress->numero = $this->billingAddress->numero;
            $this->deliveryAddress->complemento = $this->billingAddress->complemento;
            $this->deliveryAddress->bairro = $this->billingAddress->bairro;
            $this->deliveryAddress->cidade = $this->billingAddress->cidade;
            $this->deliveryAddress->estado = $this->billingAddress->estado;
        } else {
            $queryBuilder = $this->addressService->where('id_cliente', '=', $this->user->id, true);
            $deliveryAddress = $this->addressService->where('tipo', '=', Enderecos::DELIVERY_ADDRESS, false, $queryBuilder)->first();
            if (blank($deliveryAddress)) {
                $deliveryAddress = $this->addressService->new();
            }
            $this->deliveryAddress = $deliveryAddress;
        }
    }

    /** Se ativado a cópia do endereço, irá completar o endereço de entrega conforme endereço de cobrança */
    public function updatedBillingAddress($value, $field)
    {
        if ($this->sameBillingAddress) {
            $this->deliveryAddress->$field = $value;
        }
    }


    /** Ao selecionar um método de entrega, irá preencher com o metodo(pac ou sedex) selecionado  */
    public function updatedMethodShippingSelected($methodId)
    {
        /*  $data[$company] = [
               'id' => $item['id'],
                'company' => $company,
                'service' => $service,
                'value' => $value,
                'deadline' => $deadline,
                'error' => $error,
            ]; */

        foreach ($this->optionShipping as $company => $item) {
            if ((string)$item['id'] === (string)$methodId) {
                $this->shippingSelected = $item;
                break;
            }
        }
    }

    /** Gera preço e estimativa de entrega para PAC e SEDEX */
    public function generateShipping()
    {
        $this->checkHasProductCart();
        $zip = $this->deliveryAddress->cep;
        if (blank($zip)) {
            return [];
        }
        $zip = preg_replace("/[^0-9]/", "", $zip);
        if (strlen($zip) <= 7) {
            throw new Exception("CEP inválido para calculo.", 1);
        }

        $session = session()->all();

        $produtosParaFrete = [];
        foreach ($session['products'] as $cart) {
            $produtosParaFrete[] = [
                'id' => $cart['product_combined']['id'],
                'width' => $cart['product_combined']['produto']['largura'],
                'height' => $cart['product_combined']['produto']['altura'],
                'length' => $cart['product_combined']['produto']['comprimento'],
                'weight' => $cart['product_combined']['produto']['peso'],
                'insurance_value' =>  config('melhorenvio.seguro_frete_habilitado') ? $cart['product_combined']['produto']['preco'] : 0,
                'quantity' => $cart['quantity'],
            ];
        }

        $response = $this->freteService->calculateShipping($zip, $produtosParaFrete);
        $this->optionShipping = $response;
        /*
        $response = [
            'Correios' => [
                [
                    'service' => 'PAC',
                    'value' => 20.00,
                    'deadline' => 5,
                ],
                [
                    'service' => 'SEDEX',
                    'value' => 30.00,
                    'deadline' => 3,
                ],
        ],
       */

    }

    /** Verifica se ainda há produtos no carrinho */
    public function checkHasProductCart()
    {
        if (session()->has('products')) {
            $this->products = session()->get('products');
            if (count($this->products) > 0) {
                return;
            }
        }
        return redirect()->route('site.index');
    }

    /** Metodo para finalizar a compra */
    public function finish()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            $this->deliveryAddress->id_cliente = $this->billingAddress->id_cliente = Auth::user()->id;
            $this->deliveryAddress->tipo = Enderecos::DELIVERY_ADDRESS;
            $this->billingAddress->tipo = Enderecos::BILLING_ADDRESS;
            $deliveryAddress = $this->addressService->save($this->deliveryAddress);
            $billingAddress = $this->addressService->save($this->billingAddress);

            if(blank($this->user->tipo)){
                $this->user->tipo = 2;
            }
            $this->userService->save($this->user);

             $data = [];
            foreach ($this->products as $id => $productSession) {
                $data[$id] = $productSession['quantity'];
            }

            $hasStock = $this->productCombinedService->hasStock($data);
            if (!$hasStock) {
                session()->flash('error','Alguns dos produtos selecionados estão esgotados.');
                return redirect()->route('site.index', ['updateCart' => true]);
            }

            // Criando pedido
            $dataOrder = [
                'id_cliente' => Auth::user()->id,
                'preco_produtos' => $this->subTotal,
                'opcao_frete' => $this->methodShippingSelected,
                'preco_frete' => $this->shippingSelected['value'],
                'descontos' => 0,
                'preco_total' => $this->valueTotal,
                'previsao_entrega' => $this->shippingSelected['deadline'],
                'id_endereco_entrega' => $deliveryAddress->id,
                'status' => Pedidos::STATUS_ORDER_MADE,
                'endereco_cobranca_id' => $billingAddress->id,
                'pago_em' => null,
            ];
            $order = $this->orderService->create($dataOrder);

            // Criando pagamento
            $lastDigits = substr($this->numberCard, -4);
            $dataPayment = [
                'id_pedido' => $order->id,
                'valor' => $this->valueTotal,
                'metodo_pagamento' => $this->methodPayment,
                'status' => 1,
                'ultimos_digitos' => blank($lastDigits) ? null : $lastDigits,
                'parcelas' => $this->installmentSelected ?? 1,
                'bandeira' => $this->brandCreditCard,
                'link_pagamento' => null,
                'valor_por_parcela' => $this->installmentAmount > 0 ? $this->installmentAmount : $this->valueTotal,
                'juros' => determineJuros($this->installmentSelected ?? 1),
            ];

            $payment = $this->paymentService->create($dataPayment);

            $array = explode('-', $this->user->nascimento);
            $birthday = $array[2] . '/' . $array[1] . '/' . $array[0];

            $data = [
                'nome' => $this->user->nome,
                'tokenCartao' => $this->tokenCreditCard,
                'amount' => $this->valueTotal,
                'cpf' => $this->user->cpf,
                'birthday' => $birthday,
                'telefone' => $this->user->telefone,
                'hashCartao' => $this->hashPayment,
                'email' => $this->user->email,
                'method' => $this->methodPayment,
                'parcelas' => 1,//$this->installmentSelected,
                'amountInstallments' => $this->installmentAmount,
                // mesmo valor passado no getInstalmentsPagSeguro() var: maxInstallmentNoInterest.
                'qtdsemjuros' => config('pagseguro.min_installments_without_tax'),
                'nomeCartao' => $this->nameCard,
                'bank' => $this->bankEft,
                'id_pagamento' => $order->id,
                'cobranca' => [
                    'endereco' => $billingAddress->endereco,
                    'numero' => $billingAddress->numero,
                    'complemento' => $billingAddress->complemento,
                    'bairro' => $billingAddress->bairro,
                    'cep' => $billingAddress->cep,
                    'cidade' => $billingAddress->cidade,
                    'estado' => $billingAddress->estado,
                    'pais' => 'Brasil',
                ],
                'entrega' => [
                    'endereco' => $deliveryAddress->endereco,
                    'numero' => $deliveryAddress->numero,
                    'complemento' => $deliveryAddress->complemento,
                    'bairro' => $deliveryAddress->bairro,
                    'cep' => $deliveryAddress->cep,
                    'cidade' => $deliveryAddress->cidade,
                    'estado' => $deliveryAddress->estado,
                    'pais' => 'Brasil',
                    'valor' => $this->shippingSelected['value'],
                    'tipo' => $this->shippingSelected['company'] . ' ' . $this->shippingSelected['service'],
                ],
            ];


            foreach ($this->products as $product) {
                $data['itens'][] = [
                    'id' => $product['product_combined']['id'],
                    'description' => $product['product_combined']['nome'],
                    'amount' => $product['product_combined']['preco'],
                    'quantity' => $product['quantity'],
                ];
            }

            $responsePag = [];
            try {
                $responsePag = $this->pagseguroService->pagamentoSimples($data);
            } catch (\Throwable $th) {
                // throw new Exception('Houve um erro ao enviar os dados de pagamento, resposta: ' . json_encode($responsePag['response']) . 'dados pagamento: ' .  json_encode($responsePag['DadosArray']));
                throw $th;
            }

            $allProductsCheckout = $this->productCombinedService->whereIds(array_keys($this->products));
            foreach ($this->products as $product) {
                $combined = $allProductsCheckout->firstWhere('id','=',$product['product_combined']['id']);
                //dando baixa no estoque
                $newQuantity = $combined['qtd_estoque'] - $product['quantity'];
                $productComb = $this->productCombinedService->update($combined, ['qtd_estoque' => $newQuantity]);

                // criando históricos de produtos por pedidos
                $dataProductOrders = [
                    'id_pedido' => $order['id'],
                    'id_produto' => $productComb['produto']['id'],
                    'quantidade' => $product['quantity'],
                    'produto_combinado_id' => $productComb['id'],
                ];

                $this->productOrderService->create($dataProductOrders);
            }

            //TODO check response aqui
            if ($responsePag['charges'][0]['payment_response']['message'] !== 'SUCESSO') {
                $codigo = $responsePag['charges'][0]['payment_response']['code'];
                throw new Exception('Ocorreu um erro ao finalizar o pagamento, código: ' . $codigo . ' mensagem: ' . $responsePag['charges'][0]['payment_response']['message']);
            }

            $status = null;
            switch ($responsePag['charges'][0]['payment_response']['message']) {
                case 'SUCESSO':
                    $status = Pagamentos::STATUS_PAID[1];
                    break;
                case 'PENDENTE':
                    $status = Pagamentos::STATUS_PENDING[0];
                    break;
                case 'CANCELADO':
                    $status = Pagamentos::STATUS_CANCELED[1];
                    break;
                default:
                    $status = null;
                    break;
            }

            $links = $responsePag['charges'][0]['links'];
            // Tem o link self, apontando para informacoes de "charge" e o link de cancelar pagamento
            // Queremos apenas o link self
            $linkPagamento = $links[0]['rel'] === 'SELF' ? $links[0]['href'] : null;
            $dataUpdatePayment = [
                'status' => $status,
                'link_pagamento' => $linkPagamento,
                'id_transacao' => $responsePag['charges'][0]['id'],
            ];
            $payment = $this->paymentService->update($payment, $dataUpdatePayment);

            DB::commit();

            return redirect()->route('finish', ['id' => $payment->id, 'updateCart' => true]);
        } catch (Exception $e) {
            throw $e;
            DB::rollBack();
            Log::error("Ocorreu um erro ao finalizar o processo de pagamento, erro: " . $e->getMessage());
            return redirect()->route('site.index', ['error' => 'Ocorreu um erro ao finalizar o seu pagamento, por favor tente novamente ou contacte o suporte.']);
        }
    }
}
