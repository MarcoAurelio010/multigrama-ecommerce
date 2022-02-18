<?php

namespace App\Http\Requests;

use App\Models\Atributos;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAttributeValueRequest extends FormRequest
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
        return [
            'nome' => 'required',
            'imagem' => Rule::requiredIf(
                array_key_exists('type', request()->all()) && request()->type === (string) Atributos::TYPE_COLOR && (
                    (array_key_exists('imagem_attr', request()->all()) && blank(request()->imagem_attr)) ||
                    !isset(request()->imagem_attr)
                ) &&  (!array_key_exists('cor_hexa', request()->all()) ||
                    blank(request()->cor_hexa)
                )
            ),
            'imagem_attr' => Rule::requiredIf(
                array_key_exists('type', request()->all()) && request()->type === (string) Atributos::TYPE_COLOR && (
                    (array_key_exists('imagem', request()->all()) && blank(request()->imagem)) ||
                    !isset(request()->imagem)
                ) &&  (!array_key_exists('cor_hexa', request()->all()) ||
                    blank(request()->cor_hexa)
                )
            ),
            'cor_hexa' => Rule::requiredIf(
                array_key_exists('type', request()->all()) && request()->type === (string) Atributos::TYPE_COLOR && (
                    (array_key_exists('imagem_attr', request()->all()) && blank(request()->imagem_attr) || !isset(request()->imagem_attr)) &&
                    (array_key_exists('imagem', request()->all()) && blank(request()->imagem) || !isset(request()->imagem))
                )
            ),
        ];
    }

    public function messages()
    {
        return [
            'nome.required' => 'Insira um nome válido.',
            'imagem.required' => 'Insira uma imagem válido.',
            'imagem_attr.required' => 'Insira uma imagem ou cor hexadecimal.',
            'cor_hexa.required' => 'Insira uma imagem ou cor hexadecimal.',
        ];
    }
}
