<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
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
                (array_key_exists('category_imagem', request()->all()) && blank(request()->category_imagem)) ||
                    !isset(request()->category_imagem)
            ),
            'category_imagem' => Rule::requiredIf(
                (array_key_exists('imagem', request()->all()) && blank(request()->imagem)) ||
                    !isset(request()->imagem)
            ),
            'imagem_thumb' => Rule::requiredIf(
                (array_key_exists('category_imagem_thumb', request()->all()) && blank(request()->category_imagem_thumb)) ||
                    !isset(request()->category_imagem_thumb)
            ),
            'category_imagem_thumb' => Rule::requiredIf(
                (array_key_exists('imagem_thumb', request()->all()) && blank(request()->imagem_thumb)) ||
                    !isset(request()->imagem_thumb)
            ),
        ];
    }

    public function messages()
    {
        return [
            'nome.required' => 'Insira um nome válido',
            'imagem.required' => 'Insira uma imagem válida',
            'category_imagem.required' => 'Insira uma imagem válida',
            'imagem_thumb.required' => 'Insira uma imagem válida',
            'category_imagem_thumb.required' => 'Insira uma imagem válida',
        ];
    }
}
