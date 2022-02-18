<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProdutoRequest;
use App\Models\Produtos;
use App\Services\ProdutoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class ProdutosController extends Controller
{

    /** @var ProdutoService */
    public $productService;

    /**
     * ProdutosController constructor
     */
    public function __construct(ProdutoService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * @param Request $request
     * @return View
     */
    public function index(Request $request)
    {
        $search = array_key_exists('search', $request->all()) ? $request->search : null;
        $queryBuilder = null;
        if (filled($search)) {
            $queryBuilder = $this->productService->search('nome', $search, true);
        }
        $products = $this->productService->withRelation('categorias', false, $queryBuilder);
        return view('admin.products-list')->with(compact('products'));
    }

    /**
     * @return View
     */
    public function create()
    {
        return view('admin.create-product');
    }

    /**
     * @param int $id
     * @return View
     */
    public function edit(int $id)
    {
        $product = $this->productService->find($id);
        return view('admin.create-product')->with(compact('product'));
    }


    // public function store(ProdutoRequest $produtoRequest)
    // {
    //     $data = $produtoRequest->validated();
    //     if ($produtoRequest->hasFile('image') && $produtoRequest->file('image')->isValid()) {
    //         $string = str_replace(' ', '-', $produtoRequest->image->getClientOriginalName());
    //         $path = preg_replace('/[^A-Za-z0-9.-]/', '', $string);
    //         $filename = time() . $path;
    //         $produtoRequest->file('image')->move(Produtos::DIR_UPLOADS_IMAGES, $filename);
    //         $data['source'] = $filename;
    //     }
    //     Produtos::createProduto($data);
    //     return redirect()->route('');
    // }

    // public function show($id)
    // {
    //     $produto = Produtos::find($id);
    //     return redirect()->route('', ['produto' => $produto]);
    // }

    // public function update(int $id, Request $request)
    // {
    //     Produtos::updateProduto(Produtos::find($id), $request->all());
    //     return redirect()->route('');
    // }

    // public function delete(int $id)
    // {
    //     Produtos::where('id', $id)->delete();
    //     return redirect()->route('');
    // }
}
