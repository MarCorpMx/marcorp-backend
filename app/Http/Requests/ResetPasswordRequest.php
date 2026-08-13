<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'token' => [
                'required',
                'string',
            ],

            'email' => [
                'required',
                'email:rfc,dns',
                'max:150',
            ],

            'password' => [
                'required',
                'string',
                'regex:/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$#%])[A-Za-z\d@$#%]{8,100}$/',
                'confirmed',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'token.required' => 'El token de recuperación es obligatorio.',

            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.max' => 'El correo electrónico no puede superar los 150 caracteres.',

            'password.required' => 'La nueva contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.max' => 'La contraseña no puede superar los 100 caracteres.',
            'password.regex' => 'La contraseña debe contener mayúscula, minúscula, número y un símbolo (@ $ # %).',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ];
    }
}
