<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportFilterRequest extends FormRequest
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
            | Período
            |--------------------------------------------------------------------------
            */

            'from' => [
                'nullable',
                'date',
            ],

            'to' => [
                'nullable',
                'date',
                'after_or_equal:from',
            ],

            /*
            |--------------------------------------------------------------------------
            | Cita
            |--------------------------------------------------------------------------
            */

            'status' => [
                'nullable',
                'string',
                Rule::in([
                    'pending',
                    'confirmed',
                    'cancelled',
                    'rescheduled',
                    'completed',
                ]),
            ],

            /*
            |--------------------------------------------------------------------------
            | Staff
            |--------------------------------------------------------------------------
            */

            'staff_id' => [
                'nullable',
                'integer',
            ],

            /*
            |--------------------------------------------------------------------------
            | Servicio
            |--------------------------------------------------------------------------
            */

            'service_id' => [
                'nullable',
                'integer',
            ],

            /*
            |--------------------------------------------------------------------------
            | Sucursal
            |--------------------------------------------------------------------------
            |
            | Se valida posteriormente contra la organización
            | para evitar acceder a otra organización.
            |
            */

            'branch_id' => [
                'nullable',
                'integer',
            ],
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'from' => $this->input('from') ?: null,
            'to' => $this->input('to') ?: null,
            'status' => $this->input('status') ?: null,
            'staff_id' => $this->input('staff_id')
                ? (int) $this->input('staff_id')
                : null,
            'service_id' => $this->input('service_id')
                ? (int) $this->input('service_id')
                : null,
            'branch_id' => $this->input('branch_id')
                ? (int) $this->input('branch_id')
                : null,
        ]);
    }
}
