<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProdutoCombinadoRequest;
use App\Models\ProdutosCombinados;
use Illuminate\Http\Request;

class ProdutoCombinadoController extends Controller
{

    public function index(Request $request)
    {
        $produtos = ProdutosCombinados::listProducts($request->all());
        return view('')->with(compact('produtos'));
    }

    public function store(ProdutoCombinadoRequest $produtoRequest)
    {
        ProdutosCombinados::createProdutoCombinado($produtoRequest->validated());
        return redirect()->route('');
    }

    public function edit()
    {
        return redirect()->route('');
    }

    public function show($id)
    {
        $produtoCombinado = ProdutosCombinados::find($id);
        return redirect()->route('', ['produto_combinado' => $produtoCombinado]);
    }

    public function update(int $id, Request $request)
    {
        ProdutosCombinados::updateProdutoCombinado(ProdutosCombinados::find($id), $request->all());
        return redirect()->route('');
    }

    public function delete(int $id)
    {
        ProdutosCombinados::where('id', $id)->delete();
        return redirect()->route('');
    }
}
