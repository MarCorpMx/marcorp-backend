<?php

namespace App\Http\Requests\PublicBooking;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePublicBookingRequest extends FormRequest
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

            /*
            |--------------------------------------------------------------------------
            | Appointment
            |--------------------------------------------------------------------------
            */
            'service_variant_id' => [
                'required',
                'integer',
            ],

            'staff_member_id' => [
                'required',
                'integer',
            ],

            'booking_date' => [
                'required',
                'date',
            ],

            'booking_time' => [
                'required',
                'date_format:H:i',
            ],

            /*
            |--------------------------------------------------------------------------
            | Modo
            |--------------------------------------------------------------------------
            */
            'mode' => [
                'required',
                Rule::in([
                    'online',
                    'presential'
                ]),
            ],

            /*
            |--------------------------------------------------------------------------
            | Customer
            |--------------------------------------------------------------------------
            */
            'customer' => [
                'required',
                'array',
            ],

            'customer.first_name' => [
                'required',
                'string',
                'max:100',
            ],

            'customer.last_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'customer.email' => [
                'required',
                'email:rfc,dns',
                'max:150',
            ],

            /*'customer.email' => [
                'required',
                app()->environment('production')
                    ? 'email:rfc,dns'
                    : 'email:rfc',
                'max:150',
            ],*/

            'customer.phone' => [
                'required',
                'array',
            ],

            'customer.phone.number' => [
                'required',
                'string',
                'max:30',
            ],

            'customer.phone.internationalNumber' => [
                'required',
                'string',
                'max:40',
            ],

            'customer.phone.nationalNumber' => [
                'required',
                'string',
                'max:30',
            ],

            'customer.phone.e164Number' => [
                'required',
                'string',
                'max:20',
            ],

            'customer.phone.countryCode' => [
                'required',
                'string',
                'size:2',
            ],

            'customer.phone.dialCode' => [
                'required',
                'string',
                'max:10',
            ],

            'customer.notes' => [
                'nullable',
                'string',
                'max:500',
            ],

            /*
            |--------------------------------------------------------------------------
            | Pet Grooming
            |--------------------------------------------------------------------------
            */
            'customer.pet' => [
                'nullable',
                'array',
            ],

            'customer.pet.pet_name' => [
                'required_with:customer.pet',
                'string',
                'max:100',
            ],

            'customer.pet.pet_species' => [
                'required_with:customer.pet',
                'string',
                'max:100',
            ],

            'customer.pet.pet_species_custom' => [
                'nullable',
                'string',
                'max:100',
            ],

            'customer.pet.pet_breed' => [
                'nullable',
                'string',
                'max:100',
            ],

            'customer.pet.pet_birthdate' => [
                'nullable',
                'date',
            ],

            'customer.pet.pet_gender' => [
                'nullable',
                'in:male,female,unknown',
            ],

            'customer.pet.pet_weight' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'customer.pet.pet_weight_unit' => [
                'nullable',
                'in:kg,lb',
            ],

        ];
    }

    public function messages(): array
    {
        return [

            'service_variant_id.required' => 'Debes seleccionar un servicio.',

            'staff_member_id.required' => 'Debes seleccionar un profesional.',

            'booking_date.required' => 'Debes seleccionar una fecha.',

            'booking_time.required' => 'Debes seleccionar un horario.',

            'mode.required' => 'Debes seleccionar la modalidad de la cita.',

            'mode.in' => 'La modalidad seleccionada no es válida.',

            'customer.first_name.required' => 'El nombre es obligatorio.',

            'customer.email.required' => 'El correo electrónico es obligatorio.',

            'customer.email.email' => 'El correo electrónico no es válido.',

            'customer.phone.required' => 'El teléfono es obligatorio.',

            'customer.phone.number.required' => 'El teléfono es obligatorio.',

            'customer.phone.internationalNumber.required' => 'El teléfono es obligatorio.',

            'customer.phone.nationalNumber.required' => 'El teléfono es obligatorio.',

            'customer.phone.e164Number.required' => 'El teléfono es obligatorio.',

            'customer.phone.countryCode.required' => 'El país del teléfono es obligatorio.',

            'customer.phone.dialCode.required' => 'El código internacional es obligatorio.',

            'customer.pet.pet_name.required_with' => 'El nombre de la mascota es obligatorio.',

            'customer.pet.pet_species.required_with' => 'Debes indicar la especie de la mascota.',

        ];
    }
}
