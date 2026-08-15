<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Branch;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AppointmentNotificationService
{

    public function __construct(
        protected NotificationService $notificationService,
        protected AppointmentTimezoneService $timezoneService,
        protected LocationService $locationService,
        protected FeatureUsageService $featureUsageService,
    ) {}

    // Método para cargar relaciones
    protected function loadAppointment(
        Appointment $appointment
    ): Appointment {

        return $appointment->load([
            'client',
            'staff',
            'branch',
            'organization',
            'branchServiceVariant.branchService',
        ]);
    }

    // Obtener fecha local
    protected function getLocalStart(
        Appointment $appointment
    ): Carbon {

        $timezone =
            $appointment->branch?->timezone
            ?? config('app.timezone');

        return $this->timezoneService->utcToLocal(
            $appointment->start_datetime,
            $timezone
        );
    }

    // Obtener nombre del servicio
    protected function getServiceLabel(
        Appointment $appointment
    ): string {

        $service = $appointment->branchServiceVariant?->branchService?->name;

        $variant = $appointment->branchServiceVariant?->name;


        return trim(
            "{$service} - {$variant}",
            ' -'
        );
    }

    // URL gestión
    protected function buildManageUrl(
        Appointment $appointment
    ): string {

        return config('services.booking.front_url')
            . "/{$appointment->organization->slug}"
            . "/{$appointment->branch->slug}"
            . "/manage/{$appointment->reference_code}";
    }

    // URL token
    protected function buildTokenUrl(
        Appointment $appointment,
        string $token
    ): string {

        return config('services.booking.front_url')
            . "/{$appointment->organization->slug}"
            . "/{$appointment->branch->slug}"
            . "/result/{$token}";
    }

    // Configurar "modo" de la cita
    private function getModeLabel(?string $mode): ?string
    {
        return match ($mode) {
            'online' => 'En línea',
            'presential' => 'Presencial',
            default => $mode,
        };
    }


    // Obtener datos de la cita
    private function buildAppointmentNotificationData(
        Appointment $appointment,
        array $extra = []
    ): array {
        $appointment = $this->loadAppointment($appointment);

        $start = $this->getLocalStart($appointment);

        $client = $appointment->client;

        // Nombre del cliente
        $displayName = null;

        if ($client) {
            $displayName = $client->preferred_name
                ?: trim(
                    $client->first_name .
                        ($client->last_name ? ' ' . $client->last_name : '')
                );
        }

        // Dirección
        $branchAddress = $appointment->branch
            ? $this->locationService->buildBranchAddress($appointment->branch)
            : null;

        $mapsUrl = $appointment->branch
            ? $this->locationService->buildGoogleMapsUrl($appointment->branch)
            : null;

        $directionsUrl = $appointment->branch
            ? $this->locationService->buildGoogleMapsDirectionsUrl($appointment->branch)
            : null;


        return array_merge([

            'first_name' => $appointment->client?->first_name,
            'last_name' => $appointment->client?->last_name,
            'full_name' => trim(
                $appointment->client?->first_name . ' ' . ($appointment->client?->last_name ?? '')
            ),
            'display_name' => $displayName,
            'friendly_name' => $appointment->client
                ? (
                    $appointment->client->preferred_name
                    ?: $appointment->client->first_name
                )
                : null,


            'email' => $appointment->client?->email,

            'organization_name' => $appointment->organization?->name,

            'service_name' => $this->getServiceLabel($appointment),
            'duration_label' => $appointment->branchServiceVariant
                ? $appointment->branchServiceVariant->duration_minutes . ' minutos'
                : null,

            //'staff_name' => $appointment->staffMember?->display_name,
            'staff_name' => $appointment->staff?->name,

            'mode' => $this->getModeLabel($appointment->mode),

            'date' => $start->format('d/m/Y'),
            'time' => $start->format('H:i'),

            'reference_code' => $appointment->reference_code,

            'notes' => $appointment->notes,
            'cancellation_reason' => $appointment->cancellation_reason,

            /*'rescheduled_at' => $appointment->rescheduled_at
                ? $appointment->rescheduled_at->format('d/m/Y H:i')
                : null,*/
            'rescheduled_at' => $appointment->rescheduled_at
                ? $this->timezoneService
                ->utcToLocal(
                    $appointment->rescheduled_at,
                    $appointment->branch?->timezone ?? config('app.timezone')
                )
                ->format('d/m/Y H:i')
                : null,

            'reschedule_reason' => $appointment->reschedule_reason,

            'rescheduled_source' => $appointment->rescheduled_source,

            'meeting_url' => $appointment->mode === 'online'
                ? $appointment->meeting_url
                : null,

            'meeting_provider' => $appointment->meeting_provider,

            'branch_name' => $appointment->branch?->name,

            'branch_address' => $appointment->mode === 'presential'
                ? $branchAddress
                : null,

            'maps_url' => $appointment->mode === 'presential'
                ? $mapsUrl
                : null,

            'directions_url' => $appointment->mode === 'presential'
                ? $directionsUrl
                : null,

            'final_price_formatted' => number_format(
                $appointment->final_price,
                2
            ),
            'deposit_amount' => $appointment->deposit_amount > 0
                ? number_format($appointment->deposit_amount, 2)
                : null,


            // mascota
            'pet_name' => $appointment->pet?->name,
            'pet_species' => $appointment->pet?->species,
            'pet_breed' => $appointment->pet?->breed,

        ], $extra);
    }

    /*
    |--------------------------------------------------------------------------
    | Crear cita
    |--------------------------------------------------------------------------
    */

    public function sendCreated(
        Appointment $appointment,
        ?array $tokens = null,
        array $options = []
    ): void {

        $appointment = $this->loadAppointment($appointment);
        $branch = $appointment->branch;

        $start = $this->getLocalStart($appointment);

        $client = $appointment->client;

        $organization = $appointment->organization;

        $serviceName = $this->getServiceLabel($appointment);

        $manageUrl = $this->buildManageUrl($appointment);


        /*
        |--------------------------------------------------------------------------
        | Verificar si esta operación requiere crédito de mensajes
        |--------------------------------------------------------------------------
        |
        | Si el cliente NO será notificado y tampoco hay notificaciones
        | internas, no tiene sentido consumir un crédito.
        |
        | En public_web normalmente ambas serán true, por lo que el
        | comportamiento actual se mantiene intacto.
        |
        */

        $notifyClient = $options['notify_client'] ?? true;
        $notifyInternal = $options['notify_internal'] ?? true;

        $shouldConsumeMessageCredit =
            $notifyClient ||
            $notifyInternal;


        if ($shouldConsumeMessageCredit) {

            try {

                $this->featureUsageService->consume(
                    $organization,
                    'citas',
                    'messages'
                );
            } catch (\RuntimeException $e) {

                Log::info(
                    'Monthly notification limit reached. No hay créditos de mensajes disponibles.',
                    [
                        'organization_id' => $organization->id,
                        'appointment_id' => $appointment->id,
                        'source' => $appointment->source,
                        'notify_client' => $notifyClient,
                        'notify_internal' => $notifyInternal,
                    ]
                );

                return;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | CLIENTE
        |--------------------------------------------------------------------------
        */

        if ($options['notify_client'] ?? true) {


            $type =
                $appointment->source === 'admin_panel'
                ? 'appointment_created_by_staff'
                : 'appointment_request_received';


            $data = $this->buildAppointmentNotificationData(
                $appointment,
                [
                    'manage_url' => $manageUrl,
                ]
            );

            $this->notificationService->trigger(
                type: $type,
                data: $data,

                organization: $organization,
                branch: $branch,

                recipient: $client->email,

                recipientName: $client->first_name,

                userId: $options['user_id'] ?? null,
                origin: $options['origin'],

                notifiable: $appointment,

                subsystemCode: 'citas'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | INTERNO
        |--------------------------------------------------------------------------
        */
        if ($options['notify_internal'] ?? true) {

            $confirmUrl = null;
            $cancelUrl = null;

            if ($tokens) {

                $confirmUrl =
                    $this->buildTokenUrl(
                        $appointment,
                        $tokens['confirm']->token
                    );

                $cancelUrl =
                    $this->buildTokenUrl(
                        $appointment,
                        $tokens['cancel']->token
                    );
            }

            $data = $this->buildAppointmentNotificationData(
                $appointment,
                [
                    'confirm_url' => $confirmUrl,
                    'cancel_url'  => $cancelUrl,
                ]
            );

            $this->notificationService->trigger(
                type: 'appointment_internal_notification',

                data: $data,

                organization: $organization,
                branch: $branch,

                recipient: null,

                recipientName: null,

                userId: $options['user_id'] ?? null,
                origin: $options['origin'],

                notifiable: $appointment,

                subsystemCode: 'citas',

                applyNotificationRecipients: true
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Confirmar cita
    |--------------------------------------------------------------------------
    */

    public function sendConfirmed(
        Appointment $appointment,
        ?string $origin,
        ?int $userId = null,
        ?string $note = null
    ): void {

        $appointment = $this->loadAppointment($appointment);

        $branch = $appointment->branch;
        $client = $appointment->client;
        $organization = $appointment->organization;

        $data = $this->buildAppointmentNotificationData(
            $appointment,
            [
                'manage_url' => $this->buildManageUrl($appointment),
                'notes' => $note,
            ]
        );

        try {

            $this->notificationService->trigger(
                type: 'appointment_confirmed',

                data: $data,

                organization: $organization,
                branch: $branch,

                recipient: $client->email,
                recipientName: $client->first_name,

                userId: $userId,
                origin: $origin,

                notifiable: $appointment,

                subsystemCode: 'citas',

                applyNotificationRecipients: false
            );
        } catch (\Exception $e) {

            Log::error(
                'Error sending confirmation email: ' . $e->getMessage()
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Cancelar cita
    |--------------------------------------------------------------------------
    */
    public function sendCancelled(
        Appointment $appointment,
        ?string $note = null,
        string $source = 'admin',
        ?int $userId = null
    ): void {

        $appointment = $this->loadAppointment($appointment);

        $origin = $source;
        if ($source === 'admin') {
            $origin = 'admin_panel';
        }

        /*
        |--------------------------------------------------------------------------
        | CLIENTE CANCELA -> email solo a staff
        |--------------------------------------------------------------------------
        */
        if ($source === 'client') {

            $data = $this->buildAppointmentNotificationData(
                $appointment,
                [
                    'note' => $note,
                ]
            );

            try {

                $this->notificationService->trigger(
                    type: 'appointment_client_cancelled',

                    data: $data,

                    organization: $appointment->organization,
                    branch: $appointment->branch,

                    recipient: null,
                    recipientName: null,

                    userId: $userId,
                    origin: $origin,

                    notifiable: $appointment,

                    subsystemCode: 'citas',

                    applyNotificationRecipients: true
                );
            } catch (\Exception $e) {

                Log::error(
                    'Error staff notification: ' . $e->getMessage()
                );
            }

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | STAFF CANCELA -> email al cliente
        |--------------------------------------------------------------------------
        */

        $bookingUrl = config('services.booking.front_url')
            . "/{$appointment->organization->slug}/{$appointment->branch->slug}";

        $data = $this->buildAppointmentNotificationData(
            $appointment,
            [
                'booking_url' => $bookingUrl,
            ]
        );

        try {

            $this->notificationService->trigger(
                type: 'appointment_cancelled',

                data: $data,

                organization: $appointment->organization,
                branch: $appointment->branch,

                recipient: $appointment->client->email,
                recipientName: $appointment->client->first_name,

                userId: $userId,
                origin: $origin,

                notifiable: $appointment,

                subsystemCode: 'citas',

                applyNotificationRecipients: false
            );
        } catch (\Exception $e) {

            Log::error(
                'Error sending cancellation email: ' . $e->getMessage()
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Reagendar cita
    |--------------------------------------------------------------------------
    */
    public function sendRescheduled(
        Appointment $appointment,
        string $note,
        array $tokens,
        string $source,
        ?int $userId = null
    ): void {
        $appointment = $this->loadAppointment($appointment);
        $branch = $appointment->branch;

        $client = $appointment->client;
        $organization = $appointment->organization;
        $serviceName = $this->getServiceLabel($appointment);

        $newDate = $this->getLocalStart(
            $appointment
        );

        $origin = $source;
        if ($source === 'admin') {
            $origin = 'admin_panel';
        }

        // URLs
        $confirmUrl = isset($tokens['confirm'])
            ? $this->buildTokenUrl(
                $appointment,
                $tokens['confirm']->token
            )
            : null;

        $cancelUrl = isset($tokens['cancel'])
            ? $this->buildTokenUrl(
                $appointment,
                $tokens['cancel']->token
            )
            : null;


        $manageUrl = $this->buildManageUrl(
            $appointment
        );

        $data = $this->buildAppointmentNotificationData(
            $appointment,
            [
                'manage_url' => $manageUrl,

                'confirm_url' => $confirmUrl,
                'cancel_url'  => $cancelUrl,

                'new_date' => $newDate->format('d/m/Y H:i'),

                // únicamente para el correo interno
                'note' => $note,
            ]
        );

        /*
        |-------------------------------------------------
        | CLIENTE REAGENDA -> notificación a staff y a cliente
        |-------------------------------------------------
        */
        if ($source === 'client') {
            // Notificación a CLIENTE
            try {
                $this->notificationService->trigger(
                    type: 'appointment_rescheduled',

                    data: $data,

                    organization: $organization,
                    branch: $branch,

                    recipient: $client->email,
                    recipientName: $client->first_name,

                    userId: $userId,
                    origin: $origin,

                    notifiable: $appointment,

                    subsystemCode: 'citas',

                    applyNotificationRecipients: false
                );
            } catch (\Exception $e) {
                Log::error("Error sending reschedule email to client: " . $e->getMessage());
            }

            // Notificación INTERNA
            try {
                $this->notificationService->trigger(
                    type: 'appointment_reschedule_requested',

                    data: $data,

                    organization: $organization,
                    branch: $branch,

                    recipient: null,
                    recipientName: null,

                    userId: $userId,
                    origin: $origin,

                    notifiable: $appointment,

                    subsystemCode: 'citas',

                    applyNotificationRecipients: true
                );
            } catch (\Exception $e) {
                Log::error("Error sending reschedule email to staff: " . $e->getMessage());
            }

            return;
        }

        /*
        |-------------------------------------------------
        | STAFF REAGENDA -> notificación solo a cliente
        |-------------------------------------------------
        */
        try {
            $this->notificationService->trigger(
                type: 'appointment_reschedule_proposed',

                data: $data,

                organization: $organization,
                branch: $branch,

                recipient: $client->email,
                recipientName: $client->first_name,

                userId: $userId,
                origin: $origin,

                notifiable: $appointment,

                subsystemCode: 'citas',

                applyNotificationRecipients: false
            );
        } catch (\Exception $e) {
            Log::error("Error sending reschedule email (staff->client): " . $e->getMessage());
        }
    }
}
