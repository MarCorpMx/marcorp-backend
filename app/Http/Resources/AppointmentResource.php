<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'timezone' => $this->timezone,

            'start' => $this->start_datetime->toIso8601String(),
            'end'   => $this->end_datetime->toIso8601String(),

            'date' => $this->start_datetime->format('Y-m-d'),
            'time' => $this->start_datetime->format('H:i'),

            'client' => [
                'id' => $this->client?->id,
                'name' => $this->client?->full_name ?? $this->client?->name,
            ],

            'pet' => $this->pet ? [
                'id' => $this->pet->id,
                'name' => $this->pet->name,
                'species' => $this->pet->species,
                'speciesCustom' => $this->pet->species_custom,
                'breed' => $this->pet->breed,
                'gender' => $this->pet->gender,
                'weight' => $this->pet->weight,
                'weightUnit' => $this->pet->weight_unit,
                'color' => $this->pet->color,
                'birthDate' => $this->pet->birth_date?->format('Y-m-d'),
                'photoUrl' => $this->pet->photo_url,
                'status' => $this->pet->status,
            ] : null,

            'service' => [
                'id' => $this->serviceVariant?->id,
                'main' => [
                    'id' => $this->serviceVariant?->service?->id,
                    'name' => $this->serviceVariant?->service?->name,
                    'color' => $this->serviceVariant?->service?->color,
                ],
                'variant' => [
                    'name' => $this->serviceVariant?->name,
                    'duration' => $this->serviceVariant?->duration_minutes,
                    'price' => $this->serviceVariant?->price,
                ],
            ],

            'staff' => [
                'id' => $this->staff?->id,
                'name' => $this->staff?->name,
            ],

            'mode' => $this->mode,

            'status' => $this->status,

            'notes' => $this->notes,

            'appointmentNotes' => $this->appointmentNotes->map(function ($note) {
                return [
                    'id' => $note->id,
                    'type' => $note->type,
                    'note' => $note->note,
                    'created_at' => $note->created_at,
                    'user' => [
                        'id' => $note->user?->id,
                        'name' => $note->user?->name,
                    ]
                ];
            }),
        ];
    }
}
