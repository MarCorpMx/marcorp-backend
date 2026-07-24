<?php

namespace App\Helpers;

use Illuminate\Validation\ValidationException;

class AvailabilityErrorHelper
{
    public static function throw(string $code): never
    {
        $message = self::map($code);

        throw ValidationException::withMessages([
            'booking' => [$message]
        ]);
    }

    public static function map(string $code): string
    {
        return [

            'appointment_conflict' =>
            'Ya existe una cita en ese horario.',

            'manual_block_conflict' =>
            'Existe un bloqueo en ese horario.',

            'recurring_block_conflict' =>
            'Ese horario está bloqueado.',

            'outside_working_hours' =>
            'El horario está fuera del horario laboral.',

            'non_working_day' =>
            'Ese día no es laborable.',

            'no_schedule' =>
            'El profesional no tiene horario configurado.',

            'multi_day_not_allowed' =>
            'No puedes reservar en varios días.',

        ][$code] ?? 'Horario no disponible.';
    }
}
