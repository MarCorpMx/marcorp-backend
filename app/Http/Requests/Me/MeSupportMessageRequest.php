<?php

namespace App\Http\Requests\Me;

use Illuminate\Foundation\Http\FormRequest;

class MeSupportMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'message' => [
                'required',
                'string',
                'min:2',
                'max:1000',
            ],

        ];
    }

    public function messages(): array
    {
        return [

            'message.required' => 'Debes escribir un mensaje.',

            'message.min' => 'El mensaje debe contener al menos 2 caracteres.',

            'message.max' => 'El mensaje no puede superar los 1000 caracteres.',

        ];
    }

    public function attributes(): array
    {
        return [

            'message' => 'mensaje',

        ];
    }
}
