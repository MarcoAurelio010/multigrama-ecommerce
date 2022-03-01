<?php

namespace App\Http\Livewire\Components\Clientes;

use App\Models\Enderecos;
use App\Models\User;
use App\Services\ClienteService;
use Livewire\Component;
use Livewire\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class ClienteEdit extends Component
{
    use WithFileUploads;
    
    /** @var ClienteService */
    protected $clienteService;

    /** @var string */
    public $nascimento;

    /** @var User */
    public $cliente;

    /** @var TemporaryUploadedFile */
    public $photo;

    /** @var Enderecos */
    public $enderecoCobranca;

    /** @var Enderecos */
    public $enderecoEntrega;

    public $rules = [
        'cliente.nome' => 'sometimes',
        'cliente.email' => 'sometimes',
        'cliente.telefone' => 'sometimes',
        'cliente.cpf' => 'sometimes',
        'nascimento' => 'sometimes',
        'enderecoEntrega.endereco' => 'sometimes',
        'enderecoEntrega.numero' => 'sometimes',
        'enderecoEntrega.complemento' => 'sometimes',
        'enderecoEntrega.bairro' => 'sometimes',
        'enderecoEntrega.cidade' => 'sometimes',
        'enderecoEntrega.estado' => 'sometimes',
        'enderecoEntrega.referencia' => 'sometimes',
        'enderecoCobranca.endereco' => 'sometimes',
        'enderecoCobranca.numero' => 'sometimes',
        'enderecoCobranca.complemento' => 'sometimes',
        'enderecoCobranca.bairro' => 'sometimes',
        'enderecoCobranca.cidade' => 'sometimes',
        'enderecoCobranca.estado' => 'sometimes',
        'enderecoCobranca.referencia' => 'sometimes',
    ];

    public function __construct()
    {
        $this->clienteService = app()->make(ClienteService::class);
    }

    public function mount(int $id)
    {
        /** @var User|null */
        $cliente = $this->clienteService->find($id);

        if (!$cliente) {
            session()->flash('message', 'Cliente não encontrado.');
            return redirect()->route('admin.clients.index');
        }

        $this->cliente = $cliente;
        $this->nascimento = formatDateWithoutTime($cliente->nascimento);
        $this->enderecoEntrega = $cliente->enderecoEntrega() ?? new Enderecos();
        $this->enderecoCobranca = $cliente->enderecoCobranca() ?? new Enderecos();
    }

    public function save()
    {
        if ($this->photo) {
            $path = $this->cliente::DIR_UPLOADS_IMAGES;
            $filename = $this->cliente->id . '.' . $this->photo->guessExtension();
            $this->photo->storeAs('public/' . $path, $filename);

            $this->cliente->imagem = 'storage/' . $path . '/' . $filename;
        }

        $this->cliente->nascimento = parseDate($this->nascimento);
        $this->cliente->save();

        $this->enderecoCobranca->id_cliente = $this->cliente->id;
        $this->enderecoCobranca->tipo = Enderecos::BILLING_ADDRESS;
        $this->enderecoCobranca->save();

        $this->enderecoEntrega->id_cliente = $this->cliente->id;
        $this->enderecoEntrega->tipo = Enderecos::DELIVERY_ADDRESS;
        $this->enderecoEntrega->save();
    }

    public function render()
    {
        return view('livewire.components.clients.edit')->layout('layouts.admin', ['hide_menu' => true]);
    }
}
