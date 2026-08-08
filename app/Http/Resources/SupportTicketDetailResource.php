<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

use App\Http\Resources\SupportMessageResource;

class SupportTicketDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [

            'id' => $this->id,

            'ticket_code' => $this->ticket_code,

            'subject' => $this->subject,

            'category' => [

                'key' => $this->category,

                'label' => match ($this->category) {

                    'technical' => 'Soporte técnico',

                    'billing' => 'Facturación',

                    'account' => 'Cuenta',

                    'feature' => 'Solicitud de funcionalidad',

                    default => 'Otro',
                },

            ],

            'status' => $this->status,

            'priority' => $this->priority,

            'created_at' => $this->created_at,

            'messages' => SupportMessageResource::collection(
                $this->messages
            ),

        ];
    }
}
