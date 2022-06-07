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
use Intervention\Image\ImageManagerStatic as Image;

class ClientData extends Component
{
    use WithFileUploads;

    public Enderecos $enderecoCobranca;

    public Enderecos $enderecoEntrega;

    public User $client;

    /** @var TemporaryUploadedFile|null */
    public $photo = null;

    protected $messages = [
        // Client messages
        'client.nome.required' => 'Insira um nome válido',
        'client.email.required' => 'Insira um email válido.',
        'client.email.email' => 'Insira um email válido.',
        'client.email.unique' => 'Endereço de email já está em uso.',
    ];

    public function mount(EnderecoService $addressService)
    {
        $this->client = Auth::user();
        $address = $addressService->where('id_cliente', '=', $this->client->id);
        if (count($address) > 0) {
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
            $this->enderecoCobranca->id_cliente = $this->client->id;
            $this->enderecoCobranca->tipo = Enderecos::BILLING_ADDRESS;
            $this->enderecoEntrega = $addressService->new();
            $this->enderecoEntrega->id_cliente = $this->client->id;
            $this->enderecoEntrega->tipo = Enderecos::DELIVERY_ADDRESS;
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
            Image::make(storage_path('app/' . $tempPath))->orientate()->resize(200, 200, function ($c) {
                $c->aspectRatio();
                $c->upsize();
            })->save(User::DIR_UPLOADS_IMAGES . '/' . $filename);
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
            'client.nascimento' => '',
            'client.cpf' => 'sometimes',
            'client.telefone' => 'sometimes',

            // Billing address rules
            'enderecoCobranca.id_cliente' => 'sometimes',
            'enderecoCobranca.tipo' => 'sometimes',
            'enderecoCobranca.cep' => 'sometimes',
            'enderecoCobranca.endereco' => 'sometimes',
            'enderecoCobranca.numero' => 'sometimes',
            'enderecoCobranca.bairro' => 'sometimes',
            'enderecoCobranca.cidade' => 'sometimes',
            'enderecoCobranca.estado' => 'sometimes',
            'enderecoCobranca.complemento' => 'sometimes',

            // Delivery address rules
            'enderecoEntrega.id_cliente' => 'sometimes',
            'enderecoEntrega.tipo' => 'sometimes',
            'enderecoEntrega.cep' => 'sometimes',
            'enderecoEntrega.endereco' => 'sometimes',
            'enderecoEntrega.numero' => 'sometimes',
            'enderecoEntrega.bairro' => 'sometimes',
            'enderecoEntrega.cidade' => 'sometimes',
            'enderecoEntrega.estado' => 'sometimes',
            'enderecoEntrega.complemento' => 'sometimes',
        ];
    }

    public function verificaCep($value, $tipo){
        $cep = str_replace("-", "", $value);
        if(strlen($cep) != 8){
            return false;
        }
        $url="https://viacep.com.br/ws/" . $cep . "/json/";
        $curl = curl_init();

        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_URL, $url);

        $retorno = curl_exec($curl);
        $http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        $json = json_decode($retorno);

        if($http_status != 200 || isset($json->erro)){
            return false;
        }

        if($tipo == 1){
            $this->enderecoCobranca->endereco = !empty($json->logradouro) ? $json->logradouro : null;
            $this->enderecoCobranca->bairro = !empty($json->bairro) ? $json->bairro : null;
            $this->enderecoCobranca->cidade = !empty($json->localidade) ? $json->localidade : null;
            $this->enderecoCobranca->estado = !empty($json->uf) ? $json->uf : null;
            $this->enderecoCobranca->complemento = !empty($json->complemento) ? $json->complemento : null;
        } else {
            $this->enderecoEntrega->endereco = !empty($json->logradouro) ? $json->logradouro : null;
            $this->enderecoEntrega->bairro = !empty($json->bairro) ? $json->bairro : null;
            $this->enderecoEntrega->cidade = !empty($json->localidade) ? $json->localidade : null;
            $this->enderecoEntrega->estado = !empty($json->uf) ? $json->uf : null;
            $this->enderecoEntrega->complemento = !empty($json->complemento) ? $json->complemento : null;
        }
    }
}
