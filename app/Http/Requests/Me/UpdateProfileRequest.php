<?php

namespace App\Http\Requests\Me;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'first_name' => [
                'required',
                'string',
                'max:100',
            ],

            'last_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'username' => [
                'required',
                'string',
                'min:4',
                'max:100',

                Rule::unique('users', 'username')
                    ->ignore($this->user()->id),
            ],

            'phone' => [
                'required',
                'array',
            ],

            /*'phone.e164Number' => [
                'required',
                'string',
                'max:25',
            ],

            'phone.countryCode' => [
                'required',
                'string',
                'size:2',
            ],*/

            'job_title' => [
                'nullable',
                'string',
                'max:150',
            ],

        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'El nombre es obligatorio.',

            'phone.required' => 'El teléfono es obligatorio.',

            'phone.e164Number.required' => 'El teléfono es obligatorio.',

            'username.required' => 'El nombre de usuario es obligatorio.',

            'username.unique' => 'Ese nombre de usuario ya está siendo utilizado, por favor escoge otro.',

        ];
    }
}
