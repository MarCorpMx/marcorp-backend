<?php

namespace App\Http\Requests\Me;

use Illuminate\Foundation\Http\FormRequest;

class MeChangePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'current_password' => [
                'required',
                'string',
            ],

            'password' => [
                'required',
                'string',
                'confirmed',
                'regex:/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$#%])[A-Za-z\d@$#%]{8,100}$/',
            ],

        ];
    }

    public function messages(): array
    {
        return [

            'current_password.required' =>
            'Debes ingresar tu contraseña actual.',

            'password.required' =>
            'La nueva contraseña es obligatoria.',

            'password.confirmed' =>
            'Las contraseñas no coinciden.',

            'password.regex' =>
            'La contraseña debe contener al menos una mayúscula, una minúscula, un número y uno de los siguientes símbolos: @ $ # %',

        ];
    }

    public function attributes(): array
    {
        return [

            'current_password' => 'contraseña actual',

            'password' => 'nueva contraseña',

        ];
    }
}
