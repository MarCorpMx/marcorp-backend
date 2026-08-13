<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | Anti Spam
            |--------------------------------------------------------------------------
            */

            'website' => [
                'nullable',
                'string',
                'max:255',
            ],

            'form_time' => [
                'required',
                'integer',
            ],

            'email' => [
                'required',
                'email:rfc,dns',
                'max:150',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.max' => 'El correo electrónico no puede superar los 150 caracteres.',
        ];
    }
}
