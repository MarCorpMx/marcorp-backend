<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\UsageService;
use Illuminate\Http\Request;

use App\Models\SupportTicket;

use App\Services\SupportService;

use App\Http\Requests\Me\MeSupportRequest;
use App\Http\Requests\Me\MeSupportMessageRequest;

use App\Http\Resources\SupportTicketResource;
use App\Http\Resources\SupportTicketDetailResource;

class MeSupportController extends Controller
{

    public function __construct(
        protected SupportService $supportService,
    ) {}


    public function index(Request $request)
    {
        $organization = $request->attributes->get('organization');

        $tickets = $this->supportService->listTickets(
            organization: $organization,
            user: $request->user()
        );

        return response()->json([

            'data' => SupportTicketResource::collection($tickets),

        ]);
    }

    public function store(MeSupportRequest $request)
    {

        $organization = $request->attributes->get('organization');

        $ticket = $this->supportService->createTicket(
            organization: $organization,
            user: $request->user(),
            data: $request->validated()
        );

        return response()->json([

            'message' => 'Tu ticket fue creado correctamente. Nuestro equipo lo revisará lo antes posible.',

            'data' => $ticket,

        ], 201);
    }

    public function show(
        Request $request,
        int $ticket
    ) {

        $organization = $request->attributes->get('organization');

        $ticket = $this->supportService->showTicket(

            organization: $organization,

            user: $request->user(),

            ticketId: $ticket,

        );

        return response()->json([

            'data' => new SupportTicketDetailResource($ticket),

        ]);
    }

    public function storeMessage(
        MeSupportMessageRequest $request,
        int $ticket
    ) {

        $organization = $request->attributes->get('organization');

        $message = $this->supportService->createMessage(

            organization: $organization,

            user: $request->user(),

            ticketId: $ticket,

            data: $request->validated(),

        );

        return response()->json([

            'message' => 'Tu respuesta fue enviada correctamente.',

            'data' => $message,

        ], 201);
    }

    public function reopen()
    {
        dd('vamos a reabrir el ticket');
    }
}
