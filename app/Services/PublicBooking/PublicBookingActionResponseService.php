<?php

namespace App\Services\PublicBooking;

use App\Models\Appointment;

class PublicBookingActionResponseService
{
    public function build(
        string $status,
        ?Appointment $appointment = null
    ): array {

        return [
            'status' => $status,
            'title' => $this->title($status),
            'message' => $this->message($status),
            'color' => $this->color($status),
            'icon' => $this->icon($status),

            'appointment' => $appointment
                ? $this->appointment($appointment)
                : null,
        ];
    }

    protected function appointment(Appointment $appointment): array
    {
        return [

            'reference_code' => $appointment->reference_code,

            'service' =>
            trim(
                ($appointment->branchServiceVariant?->branchService?->name ?? '')
                    . ' - ' .
                    ($appointment->branchServiceVariant?->name ?? ''),
                ' -'
            ),

            'date' => optional($appointment->start_datetime)
                ->timezone($appointment->timezone ?? config('app.timezone'))
                ->format('d/m/Y'),

            'time' => optional($appointment->start_datetime)
                ->timezone($appointment->timezone ?? config('app.timezone'))
                ->format('H:i'),

            'status' => $appointment->status,
        ];
    }

    protected function title(string $status): string
    {
        return match ($status) {

            'confirmed' => 'Cita confirmada',

            'cancelled' => 'Cita cancelada',

            'already_confirmed' => 'Cita ya confirmada',

            'already_cancelled' => 'Cita ya cancelada',

            'expired' => 'Enlace expirado',

            'already_used' => 'Enlace utilizado',

            'already_completed' => 'Cita finalizada',

            'already_no_show' => 'No asistió',

            'invalid_token' => 'Enlace no válido',

            default => 'Error',
        };
    }

    protected function message(string $status): string
    {
        return match ($status) {

            'confirmed'
            => 'Todo está listo. La cita ha sido confirmada correctamente.',

            'cancelled'
            => 'La cita fue cancelada correctamente.',

            'already_confirmed'
            => 'Esta cita ya había sido confirmada anteriormente.',

            'already_cancelled'
            => 'Esta cita ya había sido cancelada anteriormente.',

            'already_used'
            => 'Este enlace ya fue utilizado.',

            'expired'
            => 'Este enlace ya expiró y no puede volver a utilizarse.',

            'already_completed'
            => 'Esta cita ya fue atendida.',

            'already_no_show'
            => 'Esta cita fue marcada como no asistida.',

            'invalid_token'
            => 'El enlace no es válido o ya no puede utilizarse.',

            default
            => 'No fue posible procesar esta solicitud.',
        };
    }

    protected function color(string $status): string
    {
        return match ($status) {

            'confirmed',
            'already_confirmed'
            => 'green',

            'cancelled',
            'already_cancelled'
            => 'gray',

            'expired',
            'already_used',
            'already_completed',
            'already_no_show'
            => 'yellow',

            'invalid_token'
            => 'red',

            default
            => 'red',
        };
    }

    protected function icon(string $status): string
    {
        return match ($status) {

            'confirmed',
            'already_confirmed'
            => 'CheckCircle',

            'cancelled',
            'already_cancelled'
            => 'XCircle',

            'expired',
            'already_used',
            'already_completed',
            'already_no_show'
            => 'AlertTriangle',

            'invalid_token'
            => 'AlertCircle',

            default
            => 'AlertCircle',
        };
    }
}
