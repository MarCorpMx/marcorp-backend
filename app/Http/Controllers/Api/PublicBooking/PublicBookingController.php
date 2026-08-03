<?php

namespace App\Http\Controllers\Api\PublicBooking;

use App\Http\Controllers\Controller;

use App\Models\Organization;
use App\Models\Branch;

use App\Http\Requests\PublicBooking\StorePublicBookingRequest;

use App\Services\AppointmentValidationService;
use App\Services\AppointmentService;

use App\Helpers\AvailabilityErrorHelper;

use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PublicBookingController extends Controller
{

    public function __construct(
        protected AppointmentValidationService $validationService,
        protected AppointmentService $appointmentService,
    ) {}


    public function store(
        StorePublicBookingRequest $request
    ) {

        //Es una muy buena primera capa de seguridad para el booking público. Después ya construiremos una segunda capa (PublicBookingSecurityService) para el rate limit por email/IP sin ensuciar el controller.
        /* No repetir cita con mismo email
5 minutos*/

        /* Verificación de disponibilidad
antes de guardar */

        // Honeypot
        if ($request->filled('website')) {
            abort(
                403,
                'Solicitud inválida.'
            );
        }

        // Human delay
        $formTime = (int) $request->input('form_time');

        if (
            app()->environment('production')
            //app()->environment('local')
            &&
            (
                !$formTime
                ||
                now()->timestamp - $formTime < 3
            )
        ) {

            abort(
                429,
                'Solicitud demasiado rápida.'
            );
        }

        // Resolver organización
        $organization = Organization::query()
            ->where(
                'slug',
                $request->organization_slug
            )
            ->where('status', 'active')
            ->first();

        if (!$organization) {

            abort(
                404,
                'La organización no existe.'
            );
        }

        // La organización no recibe reservas en línea
        if (!$organization->online_booking_enabled) {

            abort(
                403,
                'Las reservas en línea se encuentran temporalmente deshabilitadas.'
            );
        }

        // Resolver sucursal
        $branch = Branch::query()
            ->where(
                'organization_id',
                $organization->id
            )
            ->where(
                'slug',
                $request->branch_slug
            )
            ->where('is_active', true)
            ->first();

        if (!$branch) {

            abort(
                404,
                'La sucursal no existe.'
            );
        }

        // La sucursal fue bloqueada por el plan contratado
        if ($branch->locked_by_plan) {

            abort(
                403,
                'Esta sucursal se encuentra temporalmente bloqueada. Contacta al propietario del negocio.'
            );
        }

        // Validar Request
        $validated = $request->validated();

        // Validaciones de negocio
        $resultCreate = $this->validationService
            ->validatePublicCreate(
                $organization,
                $branch,
                $validated
            );


        // Construimos el payload para crear la cita
        $appointmentData = [

            ...$validated,

            'notes' => $validated['customer']['notes'] ?? null,

            'start_datetime_local' =>
            $validated['booking_date'] . ' ' . $validated['booking_time'],

            'timezone' =>
            $branch->timezone
                ?? $organization->timezone
                ?? config('app.timezone'),

            // ya viene del frontend
            'mode' => $validated['mode'],

            // por ahora
            'meeting_url' => null,
            'meeting_provider' => null,

        ];


        try {
            $appointment = $this->appointmentService->createAppointment(

                data: $appointmentData,

                organization: $organization,

                staff: $resultCreate['staff'],

                variant: $resultCreate['variant'],

                options: [

                    'status' => 'pending',

                    'source' => 'public_web',

                    'with_tokens' => true,

                    'user_id' => null,
                    'origin' => 'booking_public',

                    'send_notifications' => true,

                    'notify_client' => true,

                    'notify_internal' => true,

                ]

            );
        } catch (\Exception $e) {

            $availabilityCodes = [

                'appointment_conflict',
                'manual_block_conflict',
                'recurring_block_conflict',
                'outside_working_hours',
                'non_working_day',
                'no_schedule',
                'multi_day_not_allowed',

            ];

            if (in_array($e->getMessage(), $availabilityCodes, true)) {

                AvailabilityErrorHelper::throw(
                    $e->getMessage()
                );
            }

            throw $e;
        }


        return response()->json([
            'message' => 'La cita fue creada correctamente.',

            'appointment' => [
                'reference_code' => $appointment->reference_code,
                'status' => $appointment->status,
            ],
        ]);
    }
}
