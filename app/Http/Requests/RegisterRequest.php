<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterRequest extends FormRequest
{

    protected function prepareForValidation(): void
    {
        \Illuminate\Support\Facades\App::setLocale('es');
    }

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

            'first_name'   => 'required|string|min:3|max:100',
            'email'        => 'required|email|unique:users,email',
            //'password'     => 'required|min:8',
            'password' => [
                'required',
                'string',
                'regex:/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$#%])[A-Za-z\d@$#%]{8,100}$/',
            ],
            'subsystem'   => 'required|string|min:2|max:20',
            'accept_terms' => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return [
            'first_name' => 'nombre',
            'email' => 'correo electrónico',
            'password' => 'contraseña',
            'accept_terms' => 'condiciones de uso',

        ];
    }

    public function messages(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | Reglas generales
            |--------------------------------------------------------------------------
            */

            'required' =>
            'El campo :attribute es obligatorio.',

            'string' =>
            'El campo :attribute debe ser texto válido.',

            'array' =>
            'El campo :attribute tiene un formato inválido.',

            'min.string' =>
            'El campo :attribute debe contener al menos :min caracteres.',

            'max.string' =>
            'El campo :attribute no puede exceder :max caracteres.',


            /*
            |--------------------------------------------------------------------------
            | Correo electrónico
            |--------------------------------------------------------------------------
            */

            'email.email' =>
            'Ese correo electrónico no parece válido. Revísalo e inténtalo nuevamente.',

            'email.unique' =>
            'Ese correo electrónico ya está registrado. ¿Ya tienes una cuenta?',


            /*
            |--------------------------------------------------------------------------
            | Contraseña
            |--------------------------------------------------------------------------
            */

            //'password.confirmed' => 'Las contraseñas no coinciden. Revísalas y vuelve a intentarlo.',

            'password.regex' =>
            'La contraseña debe tener entre 8 y 100 caracteres e incluir al menos una mayúscula, una minúscula, un número y uno de estos caracteres: @, $, # o %.',


            /*
            |--------------------------------------------------------------------------
            | Términos
            |--------------------------------------------------------------------------
            */

            'accepted' =>
            'Debes aceptar las condiciones de uso para continuar.',

        ];
    }

    /**
     * Fuerza respuesta JSON y evita redirects a /
     */
    /*protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'ok'     => false,
                'message' => 'Por favor corrige los campos marcados e inténtalo nuevamente.',
                'errors' => $validator->errors(),
            ], 422)
        );
    }*/
}
