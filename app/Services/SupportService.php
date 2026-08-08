<?php

namespace App\Services;

use App\Models\SupportTicket;
use App\Models\SupportMessage;
use App\Models\Organization;
use App\Models\User;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Str;

use App\Services\Organization\OrganizationPlanService;

class SupportService
{

    protected OrganizationPlanService $planService;

    public function __construct(
        OrganizationPlanService $planService
    ) {
        $this->planService = $planService;
    }

    public function createTicket(
        Organization $organization,
        User $user,
        array $data
    ): SupportTicket {

        $plan = $this->planService
            ->getPlan(
                $organization,
                'citas'
            );

        $priority = 'normal';

        switch ($plan?->key) {
            case 'free':
                $priority = 'low';
                break;

            case 'basic':
                $priority = 'normal';
                break;

            case 'pro':
                $priority = 'high';
                break;

            case 'premium':
            case 'founder':
                $priority = 'urgent';
                break;

            default:
                $priority = 'normal';
        }

        return DB::transaction(function () use (
            $organization,
            $user,
            $data,
            $priority
        ) {

            $ticket = SupportTicket::create([

                'organization_id' => $organization->id,

                'user_id' => $user->id,

                'ticket_number' => $this->nextTicketNumber(),

                'ticket_code' => $this->generateTicketCode(),

                'subject' => $data['subject'],

                'category' => $data['category'],

                'status' => 'open',

                'priority' => $priority,

                'last_message_at' => now(),

                'last_message_is_staff' => false,

            ]);

            SupportMessage::create([

                'support_ticket_id' => $ticket->id,

                'user_id' => $user->id,

                'message' => $data['message'],

                'is_staff' => false,

            ]);

            return $ticket->fresh();
        });
    }


    public function listTickets(
        Organization $organization,
        User $user
    ) {
        return SupportTicket::query()

            ->with('lastMessage')

            ->where('organization_id', $organization->id)

            ->where('user_id', $user->id)

            ->latest()

            ->get()

            ->map(function ($ticket) {

                $ticket->last_message = optional(
                    $ticket->lastMessage
                )->message;

                $ticket->unread_messages = 0;

                return $ticket;
            });
    }

    public function showTicket(
        Organization $organization,
        User $user,
        int $ticketId
    ): SupportTicket {

        $ticket = SupportTicket::query()

            ->whereKey($ticketId)

            ->where('organization_id', $organization->id)

            ->where('user_id', $user->id)

            ->first();

        if (!$ticket) {

            abort(404, 'El ticket solicitado no existe.');
        }

        $ticket->load([

            'messages' => function ($query) {

                $query->orderBy('created_at');
            },

        ]);

        SupportMessage::query()

            ->where('support_ticket_id', $ticket->id)

            ->where('is_staff', true)

            ->whereNull('read_at')

            ->update([

                'read_at' => now(),

            ]);

        return $ticket->fresh()->load('messages');
    }

    public function createMessage(
        Organization $organization,
        User $user,
        int $ticketId,
        array $data
    ): SupportMessage {

        return DB::transaction(function () use (
            $organization,
            $user,
            $ticketId,
            $data
        ) {

            $ticket = SupportTicket::query()

                ->where('id', $ticketId)

                ->where('organization_id', $organization->id)

                ->where('user_id', $user->id)

                ->first();

            if (!$ticket) {

                abort(
                    404,
                    'El ticket solicitado no existe.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Validar estado
            |--------------------------------------------------------------------------
            */

            if ($ticket->status !== 'pending') {

                abort(
                    422,
                    'Este ticket no puede recibir una respuesta en este momento.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Crear mensaje
            |--------------------------------------------------------------------------
            */

            $message = SupportMessage::create([

                'support_ticket_id' => $ticket->id,

                'user_id' => $user->id,

                'message' => trim($data['message']),

                'is_staff' => false,

                'read_at' => null,

            ]);

            /*
            |--------------------------------------------------------------------------
            | Actualizar ticket
            |--------------------------------------------------------------------------
            */

            $ticket->update([

                'status' => 'open',

                'last_message_at' => now(),

                'last_message_is_staff' => false,

            ]);

            return $message->fresh();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Métodos privados
    |--------------------------------------------------------------------------
    */

    private function nextTicketNumber(): int
    {
        return (
            SupportTicket::lockForUpdate()
            ->max('ticket_number') ?? 0
        ) + 1;
    }

    private function generateTicketCode(): string
    {
        do {

            $code = sprintf(
                'ROM-%s-%s',
                strtoupper(Str::random(4)),
                strtoupper(Str::random(4))
            );
        } while (
            SupportTicket::where(
                'ticket_code',
                $code
            )->exists()
        );

        return $code;
    }
}
