<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBannerRequest extends FormRequest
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
            'texto' => 'sometimes|required',
            'sub_texto' => 'sometimes',
            'texto_botao' => 'sometimes',
            'link_botao' => 'sometimes',
            'imagem' => Rule::requiredIf(
                (array_key_exists('banner_imagem', request()->all()) && blank(request()->banner_imagem)) ||
                    !isset(request()->banner_imagem)
            ),
            'banner_imagem' => Rule::requiredIf(
                (array_key_exists('imagem', request()->all()) && blank(request()->imagem)) ||
                    !isset(request()->imagem)
            ),
        ];
    }

    public function messages()
    {
        return [
            'texto.required' => 'Insira um título válido',
            'imagem.required' => 'Insira uma imagem válida',
            'banner_imagem.required' => 'Insira uma imagem válida',
        ];
    }
}
