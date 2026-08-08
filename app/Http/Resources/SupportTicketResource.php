<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SupportTicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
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

            //'last_message' => $this->last_message,

            'last_message' => $this->whenLoaded('lastMessage', function () {
                return [
                    'message'    => $this->lastMessage->message,
                    'is_staff'   => $this->lastMessage->is_staff,
                    'created_at' => $this->lastMessage->created_at,
                ];
            }),

            'created_at' => $this->created_at,

            'updated_at' => $this->updated_at,

            'unread_messages' => $this->unread_messages,

            'last_message_is_staff' => $this->last_message_is_staff,

        ];
    }
}
