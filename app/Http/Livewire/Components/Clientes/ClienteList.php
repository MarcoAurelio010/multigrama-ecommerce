<?php

namespace App\Http\Livewire\Components\Clientes;

use App\Services\ClienteService;
use Livewire\Component;
use Livewire\WithPagination;

class ClienteList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $search = '';

    /** @var ClienteService */
    protected $clienteService;

    public function __construct()
    {
        $this->clienteService = app()->make(ClienteService::class);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $clientes = $this->clienteService->query()
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->orWhere('nome', 'like', '%' . $this->search . '%');
                    $subQuery->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->paginate();

        return view('livewire.components.clients.list', [
            'clientes' => $clientes,
        ])->layout('layouts.admin');
    }

    public function toClientePage(int $id)
    {
        return redirect()->to('/admin/clients/' . $id);
    }
}
