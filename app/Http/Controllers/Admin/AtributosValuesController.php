<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAttributeValueRequest;
use App\Models\AtributosValues;
use App\Services\AtributoValueService;
use Exception;
class AtributosValuesController extends Controller
{
    /** @var AtributoValueService */
    public $attributeValueService;

    public function __construct(AtributoValueService $attributeValueService)
    {
        $this->attributeValueService = $attributeValueService;
    }

    public function store(StoreAttributeValueRequest $request)
    {
        try {
            $id = array_key_exists('id', $request->all()) ? $request->id : null;
            if (filled($id)) {
                $attributeValue = $this->attributeValueService->find($id);
                if (empty($attributeValue)) {
                    throw new Exception("Valor de atributo não encontrado.", 1);
                }
            }
            $data = [];
            $data['nome'] = array_key_exists('nome', $request->all()) ? $request->nome : null;
            $data['cor_hexa'] = array_key_exists('cor_hexa', $request->all()) ? $request->cor_hexa : null;
            if (empty($attributeValue)) {
                $data['id_atributo'] = array_key_exists('id_atributo', $request->all()) ? $request->id_atributo : null;
            }

            if ($request->hasFile('imagem') && $request->file('imagem')->isValid()) {
                $string = str_replace(' ', '-', $request->imagem->getClientOriginalName());
                $string = preg_replace('/[^A-Za-z0-9.-]/', '', $string);
                $path = $string;
                $filename = time() . $path;
                $request->file('imagem')->move(AtributosValues::DIR_UPLOADS_IMAGES, $filename);
                $data['imagem'] = $filename;
            }

            if (empty($attributeValue)) {
                $attributeValue = $this->attributeValueService->create($data);
            } else {
                $attributeValue = $this->attributeValueService->update($attributeValue, $data);
            }
            if (blank($attributeValue)) {
                throw new Exception("Erro na criação de um novo valor de atributo", 1);
            }
            session()->flash('success', 'Valor de atributo salvo com sucesso.');
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
        }
        return redirect()->back();
    }

    /**
     * Delete the attribute value
     * @param int $id
     * @return Redirect
     */
    public function destroy(int $id)
    {
        try {
            if (blank($id)) {
                throw new Exception("Nenhum valor de atributo selecionado", 1);
            }
            $queryBuilder = $this->attributeValueService->whereIn('id', [$id], true);
            $attributeValue = $this->attributeValueService->withCount('produtos_combinados_valor', false, $queryBuilder)->first();
            if (empty($attributeValue)) {
                throw new Exception("Valor de atributo não encontrado", 1);
            }
            if ($attributeValue->produtos_combinados_valor_count > 0) {
                throw new Exception("Valor de atributo possui produtos variáveis vinculados, retire-os e tente novamente.", 1);
            }
            $return = $this->attributeValueService->delete($attributeValue);
            if (blank($return)) {
                throw new Exception("Não foi possivel deletar o valor de atributo selecionado.", 1);
            }
            session()->flash('success', 'Valor de atributo deletado com sucesso.');
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
        }
        return redirect()->back();
    }
}
