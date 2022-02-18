<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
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
            'titulo' => 'required',
            'conteudo' => 'required',
            'imagem' => Rule::requiredIf(
                (array_key_exists('post_imagem', request()->all()) && blank(request()->post_imagem)) ||
                    !isset(request()->post_imagem)
            ),
            'post_imagem' => Rule::requiredIf(
                (array_key_exists('imagem', request()->all()) && blank(request()->imagem)) ||
                    !isset(request()->imagem)
            ),
        ];
    }

    public function messages()
    {
        return [
            'titulo.required' => 'Insira um título válido',
            'conteudo.required' => 'Insira um conteúdo válido',
            'imagem.required' => 'Insira uma imagem válida',
            'post_imagem.required' => 'Insira uma imagem válida',
        ];
    }
}
