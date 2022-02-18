<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Enderecos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnderecosController extends Controller
{

    private $enderecos;

    public function __construct(Enderecos $enderecos)
    {
        $this->enderecos = $enderecos;
    }
    //Mostrar todos os Endereços cadastrados do usuário logado
    public function index()
    {
        $enderecos = $this->enderecos->where('id_cliente', 2)->get();

        dd($enderecos);

        return view('cliente.enderecos.index', compact("enderecos"));
    }

    //Form para adicionar um endereço
    public function create()
    {
        return view('cliente.enderecos.create');
    }

    // Salvar um novo endereço
    public function store(Request $request)
    {
        $this->enderecos->create([
            'id_cliente'    => Auth::user()->id,
            'identificacao' => $request["identificacao"],
            'default'       => $request["default"],
            'tipo'          => $request["tipo"],
            'cep'           => $request["cep"],
            'endereco'      => $request["endereco"],
            'numero'        => $request["numero"],
            'complemento'   => $request["complemento"],
            'bairro'        => $request["bairro"],
            'cidade'        => $request["cidade"],
            'estado'        => $request["estado"],
            'referencia'    => $request["referencia"],
        ]);

        return redirect()->back()->with(['success' => 'Endereço cadastrado com sucesso.']);
    }

    // Mostrar form para edição de endereço
    public function edit($endereco)
    {
        $endereco = $this->enderecos->findOrFail($endereco);

        dd($endereco);

        return view('cliente.enderecos.edit', compact('endereco'));
    }

    // Atualizar endereço
    public function update(Request $request, $endereco)
    {
        $endereco = $this->enderecos->findOrFail($endereco);

        $endereco->update([
            'identificacao' => $request["identificacao"] ?? $endereco->identificacao,
            'default'       => $request["default"]       ?? $endereco->default,
            'tipo'          => $request["tipo"]          ?? $endereco->tipo,
            'cep'           => $request["cep"]           ?? $endereco->cep,
            'endereco'      => $request["endereco"]      ?? $endereco->endereco,
            'numero'        => $request["numero"]        ?? $endereco->numero,
            'complemento'   => $request["complemento"]   ?? $endereco->complemento,
            'bairro'        => $request["bairro"]        ?? $endereco->bairro,
            'cidade'        => $request["cidade"]        ?? $endereco->cidade,
            'estado'        => $request["estado"]        ?? $endereco->estado,
            'referencia'    => $request["referencia"]    ?? $endereco->referencia,
        ]);


        return redirect()->back()->with(['success' => 'Endereço atualizado com sucesso.']);
    }

    // Deletar endereço
    public function delete($endereco)
    {
        $endereco = $this->enderecos->findOrFail(4);

        $endereco->delete();

        return redirect()->back()->with(['success' => 'Endereço deletado com sucesso.']);
    }
}
