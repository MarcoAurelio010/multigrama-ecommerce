<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProdutoCombinadoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'nome' => [
                'required',
                'max:255',
                Rule::unique('produtos_combinados')
                    ->whereNull('deleted_at')
            ],
            'preco' => [
                'required'
            ],
            'detalhes'=> [
                'required',
                'max:65535'
            ],
            'qtd_estoque'=> [
                'nullable',
                'numeric',
            ],
            'sku'=> [
                'nullable'
            ],
            'combinacao_atributos'=> [
                'nullable'
            ],
            'source'=> [
                'nullable'
            ],
        ];

        return $rules;
    }
}
