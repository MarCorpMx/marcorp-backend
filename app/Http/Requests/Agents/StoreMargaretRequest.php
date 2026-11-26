<?php

namespace App\Http\Requests\Agents;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreMargaretRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $message = $this->input('message');

        if (is_string($message)) {
            $this->merge(['message' => trim($message)]);
        }

        $lang = $this->input('lang');

        if (is_string($lang)) {
            $this->merge(['lang' => strtolower(trim($lang))]);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'min:1', 'max:500'],
            'lang' => ['required', 'string', 'in:es,en'],
            'sessionId' => [
                'required',
                'string',
                'min:8',
                'max:64',
                'regex:/^[A-Za-z0-9._-]+$/',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'message' => 'mensaje',
            'lang' => 'idioma',
            'sessionId' => 'identificador de sesión',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto válido.',
            'in' => 'El idioma debe ser es o en.',
            'regex' => 'El identificador de sesión tiene un formato inválido.',
            'min' => 'El campo :attribute es demasiado corto.',
            'max' => 'El campo :attribute es demasiado largo.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'ok' => false,
                'message' => 'Revisa los datos enviados.',
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}
