<?php

namespace App\Http\Livewire\MyAccount;

use App\Models\Enderecos;
use App\Models\User;
use App\Services\EnderecoService;
use App\Services\UserService;
use Livewire\Component;
use Auth;
use Livewire\WithFileUploads;
use Livewire\TemporaryUploadedFile;
use Illuminate\Support\Facades\File;

class ClientData extends Component
{
    use WithFileUploads;

    public Enderecos $enderecoCobranca;

    public Enderecos $enderecoEntrega;

    public User $client;

    /** @var TemporaryUploadedFile|null */
    public $photo = null;

    protected $messages = [
        // Delivery address messages
        'enderecoEntrega.cep.required' => 'Insira um CEP válido',
        'enderecoEntrega.endereco.required' => 'Insira uma rua válida.',
        'enderecoEntrega.numero.email' => 'Insira um número válido.',
        'enderecoEntrega.bairro.unique' => 'Insira um bairro válido.',
        'enderecoEntrega.cidade.required' => 'Insira uma cidade válida',
        'enderecoEntrega.estado.required' => 'Insira um estado válido',

        // Billing address messages
        'enderecoCobranca.cep.required' => 'Insira um CEP válido',
        'enderecoCobranca.endereco.required' => 'Insira uma rua válida.',
        'enderecoCobranca.numero.email' => 'Insira um número válido.',
        'enderecoCobranca.bairro.unique' => 'Insira um bairro válido.',
        'enderecoCobranca.cidade.required' => 'Insira uma cidade válida',
        'enderecoCobranca.estado.required' => 'Insira um estado válido',

        // Client messages
        'client.nome.required' => 'Insira um nome válido',
        'client.email.required' => 'Insira um email válido.',
        'client.email.email' => 'Insira um email válido.',
        'client.email.unique' => 'Endereço de email já está em uso.',
        'client.nascimento.required' => 'Insira uma data de nascimento válida',
        'client.cpf.required' => 'Insira um CPF válido',
        'client.telefone.required' => 'Insira um telefone válido',
    ];

    public function mount(EnderecoService $addressService)
    {
        $this->client = Auth::user();
        $address = $addressService->where('id_cliente', '=', $this->client->id);
        if (count($address) > 0) {
            if (count($address) > 2) {
                dd($address, "ERRO");
            }
            $address->map(function ($item, $key) {
                if ($item->tipo === Enderecos::BILLING_ADDRESS) {
                    $this->enderecoCobranca = $item;
                }
                if ($item->tipo === Enderecos::DELIVERY_ADDRESS) {
                    $this->enderecoEntrega = $item;
                }
            });
        } else {
            $this->enderecoCobranca = $addressService->new();
            $this->enderecoEntrega = $addressService->new();
        }
    }
    
    public function render()
    {
        return view('livewire.my-account.client-data');
    }

    public function save(UserService $userService, EnderecoService $addressService)
    {
        $this->validate();
        $this->enderecoCobranca = $addressService->save($this->enderecoCobranca);
        $this->enderecoEntrega = $addressService->save($this->enderecoEntrega);
        if ($this->photo) {
            $path = $this->client::DIR_UPLOADS_IMAGES;
            $filename = md5(time()) . '.' . $this->photo->guessExtension();
            $tempPath = $this->photo->store('temp');
            File::move(storage_path('app/' . $tempPath), public_path($path . '/' . $filename));
            if (filled($this->client->imagem)) {
                $path = $this->client::DIR_UPLOADS_IMAGES . '/' . $this->client->imagem;
                if (file_exists($path)) {
                    unlink($path);
                }
            }
            $this->client->imagem = $filename;
            $this->emit('updatedImagemProfile');
        }
        $this->client = $userService->save($this->client);
        $this->photo = null;
        session()->flash('success', 'Salvo com sucesso.');
    }

    public function rules()
    {
        return [
            // Client rules
            'client.nome' => 'required',
            'client.email' => 'required|email|unique:users,email,' . $this->client->id,
            'client.nascimento' => 'required',
            'client.cpf' => 'required',
            'client.telefone' => 'required',

            // Billing address rules
            'enderecoCobranca.cep' => 'required',
            'enderecoCobranca.endereco' => 'required',
            'enderecoCobranca.numero' => 'required',
            'enderecoCobranca.bairro' => 'required',
            'enderecoCobranca.cidade' => 'required',
            'enderecoCobranca.estado' => 'required',
            'enderecoCobranca.complemento' => 'sometimes',

            // Delivery address rules
            'enderecoEntrega.cep' => 'required',
            'enderecoEntrega.endereco' => 'required',
            'enderecoEntrega.numero' => 'required',
            'enderecoEntrega.bairro' => 'required',
            'enderecoEntrega.cidade' => 'required',
            'enderecoEntrega.estado' => 'required',
            'enderecoEntrega.complemento' => 'sometimes',
        ];
    }
}
