<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $organization = $this->attributes->get('organization');

        return [

            'client_id' => [
                'required',
                'integer',
                'exists:clients,id'
            ],

            'pet_id' => [
                $organization?->business_niche === 'pet_grooming'
                    ? 'required'
                    : 'nullable',
                'integer'
            ],

            'staff_member_id' => [
                'required',
                'integer',
                'exists:staff_members,id'
            ],

            'branch_service_variant_id' => [
                'required',
                'integer',
                'exists:branch_service_variant,id'
            ],

            'start_datetime_local' => [
                'required',
                'date'
            ],

            'timezone' => [
                'required',
                'timezone'
            ],

            'mode' => [
                'required',
                'in:presential,online'
            ],

            'meeting_url' => [
                'nullable',
                'url'
            ],

            'meeting_provider' => [
                'nullable',
                'string',
                'max:50'
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000'
            ],

            'notification_email_client' => [
                'required',
                'boolean',
            ],

            /**
             * 
             * Para citas recurrentes
             * 
             */

            'recurring' => [
                'nullable',
                'array'
            ],

            'recurring.frequency' => [
                'required_with:recurring',
                'in:daily,weekly,monthly'
            ],

            'recurring.interval' => [
                'required_with:recurring',
                'integer',
                'min:1',
                'max:52'
            ],

            'recurring.end_type' => [
                'required_with:recurring',
                'in:occurrences,date'
            ],

            'recurring.occurrences' => [
                'nullable',
                'integer',
                'min:1',
                'max:365',
                'required_if:recurring.end_type,occurrences',
            ],

            'recurring.end_date' => [
                'nullable',
                'date',
                'after_or_equal:today',
                'required_if:recurring.end_type,date',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required' => 'Debes seleccionar un cliente.',
            'client_id.exists' => 'El cliente seleccionado no existe.',

            'pet_id.required' => 'Debes seleccionar una mascota.',

            'staff_member_id.required' => 'Debes seleccionar un profesional.',
            'staff_member_id.exists' => 'El profesional seleccionado no existe.',

            'branch_service_variant_id.required' => 'Debes seleccionar un servicio.',
            'branch_service_variant_id.exists' => 'El servicio seleccionado no existe.',

            'start_datetime_local.required' => 'Debes seleccionar fecha y hora.',
            'start_datetime_local.date' => 'La fecha seleccionada no es válida.',

            'timezone.required' => 'La zona horaria es obligatoria.',
            'timezone.timezone' => 'La zona horaria no es válida.',

            'mode.required' => 'Debes seleccionar una modalidad.',
            'mode.in' => 'La modalidad seleccionada no es válida.',

            'meeting_url.url' => 'La URL de reunión no es válida.',

            'notification_email_client.required' =>
            'Debes indicar si deseas enviar la notificación al cliente.',

            'notification_email_client.boolean' =>
            'La configuración de notificación al cliente no es válida.',

            // Citas recurrentes

            'recurring.frequency.required_with' =>
            'Debes indicar la frecuencia de la recurrencia.',

            'recurring.frequency.in' =>
            'La frecuencia debe ser diaria, semanal o mensual.',

            'recurring.interval.required_with' =>
            'Debes indicar cada cuánto se repetirá la cita.',

            'recurring.interval.integer' =>
            'El intervalo de recurrencia no es válido.',

            'recurring.interval.min' =>
            'El intervalo debe ser de al menos 1.',

            'recurring.interval.max' =>
            'El intervalo no puede ser mayor a 52.',

            'recurring.end_type.required_with' =>
            'Debes indicar cómo terminará la recurrencia.',

            'recurring.end_type.in' =>
            'La recurrencia debe terminar por número de citas o por una fecha.',

            'recurring.occurrences.required_if' =>
            'Debes indicar cuántas citas se generarán.',

            'recurring.occurrences.integer' =>
            'El número de citas debe ser un número entero.',

            'recurring.occurrences.min' =>
            'La recurrencia debe generar al menos una cita.',

            'recurring.occurrences.max' =>
            'No puedes generar más de 365 citas recurrentes.',

            'recurring.end_date.required_if' =>
            'Debes indicar la fecha en que terminará la recurrencia.',

            'recurring.end_date.date' =>
            'La fecha final de la recurrencia no es válida.',

            'recurring.end_date.after_or_equal' =>
            'La fecha final de la recurrencia no puede estar en el pasado.',
        ];
    }

    public function attributes(): array
    {
        return [
            'client_id' => 'cliente',
            'pet_id' => 'mascota',
            'staff_member_id' => 'profesional',
            'branch_service_variant_id' => 'servicio',
            'start_datetime_local' => 'fecha y hora',
            'notification_email_client' => 'notificación por correo al cliente',
        ];
    }
}
