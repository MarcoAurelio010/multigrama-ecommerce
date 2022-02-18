<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Atributos;
use App\Services\AtributoService;
use Exception;
use Illuminate\Contracts\View;
use Illuminate\Http\Request;

class AtributosController extends Controller
{
    /** @var AtributoService */
    public $atributoService;

    public function __construct(AtributoService $atributoService)
    {
        $this->atributoService = $atributoService;
    }

    /**
     * Create a new attribute
     * @param Request $request
     * @return View
     */
    public function store(Request $request)
    {
        $data = $request->all();
        $atributo = $this->atributoService->create($data);
        if (is_array($atributo) && array_key_exists('error', $atributo)) {
            session()->flash('errors', ['Não foi possivel criar um novo atributo. Erro: ' . $atributo['error']]);
        }
        return redirect()->route('admin.attributes.edit', ['attribute' => $atributo->id]);
    }

    /**
     * Show the attribute
     * @param int $id
     * @return View
     */
    public function edit(int $id)
    {
        try {
            if (filled($id)) {
                $attribute = $this->atributoService->find($id);
                $attributes = $this->atributoService->all();
                if (blank($attribute)) {
                    throw new Exception("Atributo não encontrado.", 1);
                }
                if ($attribute->tipo === Atributos::TYPE_COLOR) {
                    return view('admin.variables-color')->with(compact('attribute', 'attributes'));
                } elseif ($attribute->tipo === Atributos::TYPE_SIZE) {
                    return view('admin.variables-size')->with(compact('attribute', 'attributes'));
                }
            }
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
        }
        return redirect()->back();
    }
}
