<?php

namespace App\Http\Requests\PublicBooking;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PublicCancelAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'reason' => [
                'required',
                'string',
                'max:100'
            ],

            'note' => [
                'nullable',
                'string',
                'min:10',
                'max:500'
            ]

        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {

            if (
                $this->reason === 'Otro motivo'
                &&
                blank($this->note)
            ) {

                $validator->errors()->add(
                    'note',
                    'Describe brevemente el motivo de la cancelación.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [

            'reason.required' => 'Selecciona un motivo.',

            'note.min' => 'El comentario debe contener al menos 10 caracteres.',

            'note.max' => 'El comentario no puede superar los 500 caracteres.'

        ];
    }
}
