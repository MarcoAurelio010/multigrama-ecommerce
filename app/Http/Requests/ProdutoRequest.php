<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProdutoRequest extends FormRequest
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
    public function rules(Request $request)
    {
        $rules = [
            'nome' => [
                'required',
                'max:255',
                Rule::unique('produtos')
                    ->whereNull('deleted_at')
            ],
            'preco' => [
                'required'
            ],
            'relevancia' => [
                'required',
                'numeric',
                'min:1',
                'max:10',
            ],
            'detalhes'=> [
                'required',
                'max:65535'
            ],
            'qtd_estoque'=> [
                'nullable',
                'numeric',
            ],
            'altura'=> [
                'nullable'
            ],
            'largura'=> [
                'nullable'
            ],
            'comprimento'=> [
                'nullable'
            ],
            'peso'=> [
                'nullable'
            ],
            'tem_atributos'=> [
                'nullable'
            ],
            'sku'=> [
                'nullable'
            ],
            'id_categoria'=> [
                'required'
            ],
        ];

        if($request->has('tem_atributos')){
            $atributos = [
                'atributos' => [
                    'array'
                ]
            ];
            $rules = array_merge($rules, $atributos);
        }
        return $rules;
    }

    public function messages() {
        return [
            'nome.required' => 'Insira um nome válido',
            'nome.max' => 'Insira um nome válido',
            'nome.unique' => 'Produto já cadastrado',
        ];
    }
}
