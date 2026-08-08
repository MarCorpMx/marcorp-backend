<?php

namespace App\Http\Requests\Me;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MeSupportRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'category' => [
                'required',
                Rule::in([
                    'technical',
                    'billing',
                    'account',
                    'feature',
                    'other',
                ]),
            ],

            'subject' => [
                'required',
                'string',
                'max:120',
                'min:5'
            ],

            'message' => [
                'required',
                'string',
                'max:1000',
                'min:20'
            ],

        ];
    }

    public function messages(): array
    {
        return [

            'category.required' => 'Debes seleccionar la categoría.',

            'category.in' => 'La categoría seleccionada no es válida.',

            'subject.required' => 'El asunto es obligatorio.',

            'message.required' => 'Debes indicar el problema que estas presentando.',

        ];
    }

    public function attributes(): array
    {
        return [

            'category' => 'categoría',

            'subject' => 'asunto',

            'message' => 'mensaje'

        ];
    }
}
