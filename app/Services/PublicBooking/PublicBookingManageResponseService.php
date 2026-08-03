<?php

namespace App\Services\PublicBooking;

use App\Models\Appointment;

class PublicBookingManageResponseService
{

    public function build(Appointment $appointment): array
    {
        return [

            'status' => 'success',

            'appointment' => [

                'id' => $appointment->id,

                'reference_code' => $appointment->reference_code,

                'status' => $appointment->status,

                'can_cancel' => $appointment->canBeCancelled(),

                'can_reschedule' => $appointment->canBeRescheduled(),

                'date' => optional($appointment->start_datetime)
                    ->timezone($appointment->timezone)
                    ->format('d/m/Y'),

                'time' => optional($appointment->start_datetime)
                    ->timezone($appointment->timezone)
                    ->format('H:i'),

                'end_time' => optional($appointment->end_datetime)
                    ->timezone($appointment->timezone)
                    ->format('H:i'),

                'mode' => $appointment->mode,

                'service' => [

                    'name' =>
                    $appointment
                        ->branchServiceVariant
                        ?->branchService
                        ?->name

                ],

                'variant' => [

                    'id' =>
                    $appointment
                        ->branchServiceVariant
                        ?->id,

                    'name' =>
                    $appointment
                        ->branchServiceVariant
                        ?->name,

                    'duration' =>
                    $appointment
                        ->branchServiceVariant
                        ?->duration_minutes

                ],

                'client' => [

                    'first_name' =>
                    $appointment->client?->first_name,

                    'last_name' =>
                    $appointment->client?->last_name,

                    'email' =>
                    $appointment->client?->email,

                ],

                'pet' => $appointment->pet ? [

                    'id'        => $appointment->pet->id,

                    'name'      => $appointment->pet->name,

                    'species'   => $appointment->pet->species,

                    'species_custom'   => $appointment->pet->species_custom,

                    'breed'     => $appointment->pet->breed,

                    'gender'       => $appointment->pet->gender,

                    'weight'       => $appointment->pet->weight,
                    
                    'weight_unit'       => $appointment->pet->weight_unit,                

                    'birthdate' => $appointment->pet->birthdate,

                ] : null,

                'staff' => [

                    'id' =>
                    $appointment->staff?->id,

                    'name' =>
                    $appointment->staff?->name,

                ]

            ]

        ];
    }
}
