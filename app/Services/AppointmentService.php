<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\BranchServiceVariant;
use App\Models\Organization;
use App\Models\Client;
use App\Models\StaffMember;
use App\Models\ClientPet;
use App\Services\AppointmentAvailabilityService;

use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class AppointmentService
{
    public function __construct(
        protected AppointmentAvailabilityService $availabilityService,
        protected AppointmentTokenService $tokenService,
        protected AppointmentNoteService $noteService,
        protected AppointmentNotificationService $notificationService,
        protected AppointmentTimezoneService $timezoneService,
        protected FeatureUsageService $featureUsageService,
    ) {}

    /*
    |--------------------------------------------------------------------------
    | CREAR CITA
    |--------------------------------------------------------------------------
    */

    public function createAppointment(
        array $data,
        Organization $organization,
        StaffMember $staff,
        BranchServiceVariant $variant,
        array $options = []
    ): Appointment {

        return DB::transaction(function () use ($data, $organization, $staff, $variant, $options) {

            $timezone = $data['timezone'];

            $start = Carbon::parse(
                $data['start_datetime_local'],
                $timezone
            )->utc();

            $end = $start
                ->copy()
                ->addMinutes(
                    $variant->duration_minutes
                );

            // No crear citas en fecha pasada    
            if ($start->lt(now()->utc())) {
                throw ValidationException::withMessages([
                    'start_datetime_local' => [
                        'No puedes crear citas en una fecha pasada.'
                    ]
                ]);
            }

            // Duración válida del servicio
            if (
                !$variant->duration_minutes ||
                $variant->duration_minutes <= 0
            ) {
                throw ValidationException::withMessages([
                    'service' => [
                        'El servicio no tiene una duración válida.'
                    ]
                ]);
            }

            // Modalidad online (por el momento solo pondremos enlace para el panel-admin)
            if ($options['source'] === 'admin_panel') {
                if (
                    $data['mode'] === 'online'
                    &&
                    empty($data['meeting_url'])
                ) {
                    throw ValidationException::withMessages([
                        'meeting_url' => [
                            'Debes indicar un enlace para la sesión.'
                        ]
                    ]);
                }
            }

            // Verificar si staff acepta online
            if (
                $data['mode'] === 'online'
                &&
                !$staff->accepts_online
            ) {
                throw ValidationException::withMessages([
                    'mode' => [
                        'Este profesional no acepta sesiones en línea.'
                    ]
                ]);
            }

            // Verificar si staff acepta presencial
            if (
                $data['mode'] === 'presential'
                &&
                !$staff->accepts_presential
            ) {
                throw ValidationException::withMessages([
                    'mode' => [
                        'Este profesional no acepta sesiones presenciales.'
                    ]
                ]);
            }

            // Verificamos la disponiblidad
            if ($options['source'] === 'admin_panel') {
                $this->availabilityService->validateOrFail(
                    $staff->id,
                    $variant->branch_id,
                    $start,
                    $end,
                    null,
                    false
                );
            } else {
                $this->availabilityService->validateOrFail(
                    $staff->id,
                    $variant->branch_id,
                    $start,
                    $end
                );
            }

            // Cliente
            $client = $this->resolveClient(
                $data,
                $organization
            );

            // Mascota
            $pet = $this->resolvePet(
                $data,
                $organization,
                $client
            );


            /*throw ValidationException::withMessages([
                'appointment' => ['estamos probando ando ']
            ]);*/

            // Crear cita
            $appointment = Appointment::create([
                'organization_id' => $organization->id,
                'branch_id' => $variant->branch_id,

                'client_id' => $client->id,
                'created_by' => $options['user_id'] ?? null,
                'pet_id' => $pet?->id,

                'staff_member_id' => $staff->id,

                'branch_service_variant_id' => $variant->id,

                'start_datetime' => $start,
                'end_datetime' => $end,

                'capacity_reserved' => $data['capacity'] ?? 1,

                //'is_exception' => $options['is_exception'] ?? false,
                'original_start_datetime' => $start,

                'status' => $options['status'] ?? 'pending',
                'source' => $options['source'] ?? 'public_web',

                'notes' => $data['notes'] ?? null,

                'mode' => $data['mode'] ?? $variant->mode,
                'meeting_url' => $data['meeting_url'] ?? null,
                'meeting_provider' => $data['meeting_provider'] ?? null,

                'timezone' => $timezone,

                'base_price' => $variant->price ?? 0,
                'final_price' => $variant->price ?? 0,
            ]);

            // Consumir crédito de la agenda
            $this->featureUsageService->consume(
                $organization,
                'citas',
                'agenda'
            );

            $noteType = 'client_created';
            $noteText = 'Cita creada desde el portal público';
            if ($options['source'] == 'admin_panel') {
                $noteType = 'staff_created';
                $noteText = 'Cita creada por el personal';
            }


            /******************** IMPORTANTE SI LAS NOTAS ESTAN VACIAS GENERA ERROR */

            // Generamos nota
            $this->noteService->create(
                appointment: $appointment,
                userId: $options['user_id'] ?? null,
                type: $noteType,
                note: $noteText
            );

            // rombi -> desactivar acciones por plan
            /*if (!$organization->hasFeature('appointment_email_actions')) {
                $confirmUrl = null;
                $cancelUrl = null;
            }*/

            // Generamos las notificaciones    

            //Log::info('OmData', ['data' => $options]);

            // Tokens (solo si aplica)
            $tokens = null;
            if ($options['with_tokens'] ?? true) {
                $tokens = $this->tokenService->generate($appointment);
            }

            if ($options['send_notifications'] ?? true) {
                $this->notificationService->sendCreated($appointment, $tokens, $options);
            }

            return $appointment;
        });
    }


    private function resolveClient(
        array $data,
        Organization $organization
    ): Client {

        /*
        |--------------------------------------------------------------------------
        | Panel administrativo
        |--------------------------------------------------------------------------
        */
        if (!empty($data['client_id'])) {

            $client = Client::query()
                ->where('id', $data['client_id'])
                ->where('organization_id', $organization->id)
                ->firstOrFail();

            return $client;
        }

        /*
        |--------------------------------------------------------------------------
        | Booking público
        |--------------------------------------------------------------------------
        */
        $customer = $data['customer'];

        $client = Client::firstOrCreate(

            [
                'organization_id' => $organization->id,
                'email' => $customer['email'],
            ],

            [
                'first_name' => $customer['first_name'],
                'last_name'  => $customer['last_name'] ?? null,
                'phone'      => $customer['phone'] ?? null,
            ]

        );

        /*
        |--------------------------------------------------------------------------
        | Si el cliente ya existía actualizamos datos recientes
        |--------------------------------------------------------------------------
        */
        $client->update([

            'first_name' => $customer['first_name'],

            'last_name' => $customer['last_name'] ?? null,

            'phone' => $customer['phone'] ?? null,

        ]);

        return $client;
    }

    private function resolvePet(
        array $data,
        Organization $organization,
        Client $client
    ): ?ClientPet {

        /*
        |--------------------------------------------------------------------------
        | Si la organización no es veterinaria/pet grooming
        |--------------------------------------------------------------------------
        */
        if ($organization->business_niche !== 'pet_grooming') {
            return null;
        }

        /*
        |--------------------------------------------------------------------------
        | Panel administrativo
        |--------------------------------------------------------------------------
        */
        if (!empty($data['pet_id'])) {

            return ClientPet::query()
                ->where('id', $data['pet_id'])
                ->where('organization_id', $organization->id)
                ->where('client_id', $client->id)
                ->firstOrFail();
        }

        /*
        |--------------------------------------------------------------------------
        | Booking público
        |--------------------------------------------------------------------------
        */
        $petData = $data['customer']['pet'];

        /*
        |--------------------------------------------------------------------------
        | Buscar si la mascota ya existe
        |--------------------------------------------------------------------------
        */
        $pet = ClientPet::query()
            ->where('organization_id', $organization->id)
            ->where('client_id', $client->id)
            ->where('name', $petData['pet_name'])
            //->where('species', $petData['pet_species'])
            //->where('species_custom', $petData['pet_species_custom'] ?? null)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | Crear mascota si no existe
        |--------------------------------------------------------------------------
        */
        if (!$pet) {
            $pet = ClientPet::create([

                'organization_id' => $organization->id,

                'client_id' => $client->id,

                'name' => $petData['pet_name'],

                'species' => $petData['pet_species'],

                'species_custom' => $petData['pet_species_custom'] ?? null,

                'breed' => $petData['pet_breed'] ?? null,

                'birth_date' => $petData['pet_birthdate'] ?? null,

                'gender' => $petData['pet_gender'] ?? null,

                'weight' => $petData['pet_weight'] ?? null,

                'weight_unit' => $petData['pet_weight_unit'] ?? 'kg',

            ]);

            return $pet;
        }

        /*
        |--------------------------------------------------------------------------
        | Actualizar información más reciente
        |--------------------------------------------------------------------------
        */
        $pet->update([

            'species_custom' => $petData['pet_species_custom'] ?? null,

            'breed' => $petData['pet_breed'] ?? null,

            'birth_date' => $petData['pet_birthdate'] ?? null,

            'gender' => $petData['pet_gender'] ?? null,

            'weight' => $petData['pet_weight'] ?? null,

            'weight_unit' => $petData['pet_weight_unit'] ?? 'kg',

        ]);

        return $pet;
    }


    /*
    |--------------------------------------------------------------------------
    | CONFIRMAR CITA
    |--------------------------------------------------------------------------
    */
    public function confirm(
        Appointment $appointment,
        array $data = [],
        string $source = 'admin',
        bool $sendNotifications = true
    ): Appointment {
        $appointment->update(['status' => 'confirmed']);

        $this->noteService->create(
            $appointment,
            $data['user_id'] ?? null,
            'confirmed',
            $source === 'email'
                ? 'Cita confirmada desde enlace de correo'
                : ($data['reason'] ?? 'Cita confirmada desde panel')
        );

        if ($sendNotifications) {
            if ($source === 'admin') {
                $source = 'admin_panel';
            }
            $this->notificationService->sendConfirmed($appointment, $source);
        }

        return $appointment;
    }

    /*
    |--------------------------------------------------------------------------
    | CANCELAR CITA
    |--------------------------------------------------------------------------
    */
    public function cancel(
        Appointment $appointment,
        array $data = [],
        string $source = 'admin',
        bool $sendNotifications = true
    ): Appointment {
        // $sourse => admin | client | email


        $historyNote = match ($source) {

            'client' => "Motivo: {$data['reason']}" .
                (!empty($data['note'])
                    ? "\n\nComentario:\n{$data['note']}"
                    : ''),

            'admin' => $data['reason']
                ?? 'Cita cancelada desde panel de administrador',

            'email' => 'Cita cancelada desde enlace de correo.',

            default => 'Cita cancelada.',
        };

        $appointment->update([

            'status' => 'cancelled',

            'cancelled_at' => now(),

            'cancelled_by' => $data['user_id'] ?? null,

            'cancellation_source' => $source,

            'cancellation_reason' => match ($source) {

                'admin' => $data['reason'] ?? null,

                'client' => $data['reason'] ?? null,

                'email' =>
                'La cita fue cancelada por el establecimiento. Si necesitas más información, comunícate directamente con nosotros.',

                default => null,
            },

        ]);

        $this->tokenService->revoke($appointment);

        /*$note = match ($source) {
            'email' => 'Cita cancelada desde enlace de correo',
            'client' => $data['reason'] ?? 'Cita cancelada por el cliente',
            default => $data['reason'] ?? 'Cita cancelada desde panel de administrador',
        };*/

        $this->noteService->create(
            $appointment,
            $data['user_id'] ?? null,
            $source === 'client'
                ? 'client_cancellation'
                : 'cancellation',
            $historyNote
        );

        if ($sendNotifications) {
            $this->notificationService->sendCancelled(
                $appointment,
                $historyNote,
                $source,
                $data['user_id'] ?? null
            );
        }

        return $appointment;
    }

    /*
    |--------------------------------------------------------------------------
    | REAGENDAR CITA
    |--------------------------------------------------------------------------
    */
    public function reschedule(
        Appointment $appointment,
        array $data,
        string $source = 'client',
        bool $sendNotifications = true
    ): Appointment {

        return DB::transaction(function () use (
            $appointment,
            $data,
            $source,
            $sendNotifications
        ) {


            $variant = $appointment->branchServiceVariant;

            $timezone = $this->timezoneService
                ->resolveBranchTimezone($variant->branch);


            /*
            |--------------------------------------------------------------------------
            | Construir nuevo rango UTC
            |--------------------------------------------------------------------------
            */
            $range = $this->timezoneService->buildUtcRange(
                $data['booking_date'],
                $data['booking_time'],
                $variant->duration_minutes,
                $timezone
            );

            /*Log::info([
                'range_start' => $range['start_utc']->toDateTimeString(),
                'range_tz'    => $range['start_utc']->getTimezone()->getName(),
            ]);*/

            $newStart = $range['start_utc'];
            $newEnd   = $range['end_utc'];

            /*Log::info([
                'booking_date' => $data['booking_date'],
                'booking_time' => $data['booking_time'],
                'timezone' => $timezone,
                'local' => $this->timezoneService->buildLocalDatetime(
                    $data['booking_date'],
                    $data['booking_time']
                ),
                'utc' => $range['start_utc']->toDateTimeString(),
            ]);*/

            /*
            |--------------------------------------------------------------------------
            | No permitir reagendar al pasado
            |--------------------------------------------------------------------------
            */
            if ($newStart->lt(now()->utc())) {

                throw ValidationException::withMessages([
                    'booking_date' => [
                        'No puedes reagendar una cita a una fecha pasada.'
                    ]
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Validar disponibilidad
            |--------------------------------------------------------------------------
            |
            | Admin:
            |  - Puede reagendar fuera del horario laboral.
            |
            | Cliente:
            |  - Debe respetar disponibilidad completa.
            |--------------------------------------------------------------------------
            */

            $this->availabilityService->validateOrFail(

                staffId: $appointment->staff_member_id,

                branchId: $appointment->branch_id,

                startUtc: $newStart,

                endUtc: $newEnd,

                ignoreAppointmentId: $appointment->id,

                ignoreBlockId: null,

                strictAvailability: $source !== 'admin'

            );

            /*
            |--------------------------------------------------------------------------
            | Fecha anterior
            |--------------------------------------------------------------------------
            */

            $oldStart = $appointment->start_datetime->copy();

            /*
            |--------------------------------------------------------------------------
            | Construir nota historial
            |--------------------------------------------------------------------------
            */

            $oldLocal = $appointment
                ->start_datetime
                ->copy()
                ->setTimezone($timezone);

            $newLocal = $newStart
                ->copy()
                ->setTimezone($timezone);

            $historyNote = "Horario anterior: "
                . $oldLocal->format('d/m/Y H:i')
                . "\nNuevo horario: "
                . $newLocal->format('d/m/Y H:i')
                . "\n\nMotivo: {$data['reason']}";


            if (!empty($data['note'])) {

                $historyNote .= "\n\nComentario:\n{$data['note']}";
            }

            /*
            |--------------------------------------------------------------------------
            | Actualizar cita
            |--------------------------------------------------------------------------
            */

            /*Log::info([
                'newStart' => $newStart->toDateTimeString(),
                'newStart_tz' => $newStart->getTimezone()->getName(),
            ]);*/

            $appointment->update([

                'start_datetime'      => $newStart,

                'end_datetime'        => $newEnd,

                'status'              => 'rescheduled',

                'rescheduled_at'      => now(),

                'rescheduled_source'  => $source,

                'rescheduled_by'      => $data['user_id'] ?? null,

                'reschedule_reason'   => $data['reason'],

            ]);


            /*
            |--------------------------------------------------------------------------
            | Nota historial
            |--------------------------------------------------------------------------
            */

            $this->noteService->create(

                appointment: $appointment,

                userId: $data['user_id'] ?? null,

                type: $source === 'client'
                    ? 'client_reschedule'
                    : 'staff_reschedule',

                note: $historyNote

            );

            /*
            |--------------------------------------------------------------------------
            | Regenerar tokens
            |--------------------------------------------------------------------------
            */

            $this->tokenService->revoke($appointment);

            $tokens = $this->tokenService->generate($appointment);

            /*
            |--------------------------------------------------------------------------
            | Notificaciones
            |--------------------------------------------------------------------------
            */

            if ($sendNotifications) {

                $this->notificationService->sendRescheduled(
                    appointment: $appointment,
                    note: $historyNote,
                    tokens: $tokens,
                    source: $source,
                    userId: $data['user_id'] ?? null
                );
            }

            return $appointment;
        });
    }
}
