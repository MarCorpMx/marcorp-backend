<?php

namespace App\Http\Requests\PublicBooking;

use Illuminate\Foundation\Http\FormRequest;

class PublicRescheduleAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'booking_date' => [
                'required',
                'date_format:Y-m-d'
            ],

            'booking_time' => [
                'required',
                'date_format:H:i'
            ],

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
                    'Describe brevemente el motivo del reagendado.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [

            'booking_date.required' =>
            'Selecciona una nueva fecha.',

            'booking_date.date_format' =>
            'La fecha seleccionada no es válida.',

            'booking_time.required' =>
            'Selecciona un nuevo horario.',

            'booking_time.date_format' =>
            'El horario seleccionado no es válido.',

            'reason.required' =>
            'Selecciona un motivo.',

            'note.min' =>
            'El comentario debe contener al menos 10 caracteres.',

            'note.max' =>
            'El comentario no puede superar los 500 caracteres.'

        ];
    }
}
