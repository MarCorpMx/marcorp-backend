<?php

namespace App\Services;

use App\Models\Organization;
use App\Models\OrganizationNotificationPreference;
use App\Support\Notifications\NotificationChannels;
use App\Support\Notifications\NotificationRecipients;
use App\Support\Notifications\NotificationTypes;
use Illuminate\Validation\ValidationException;

class OrganizationNotificationPreferenceService
{
    /**
     * Obtener la configuración efectiva de notificaciones
     * de una organización.
     *
     * La configuración se construye combinando:
     *
     * 1. Defaults del sistema.
     * 2. Preferencias personalizadas de la organización.
     *
     * Actualmente solamente utilizamos branch_id = null.
     */
    public function list(
        Organization $organization
    ) {

        $preferences = OrganizationNotificationPreference::query()
            ->where('organization_id', $organization->id)
            ->whereNull('branch_id')
            ->get();

        $defaults = $this->defaultPreferences();

        foreach ($preferences as $preference) {

            $key = $this->preferenceKey(
                type: $preference->type,
                channel: $preference->channel,
                recipientType: $preference->recipient_type,
            );

            if (isset($defaults[$key])) {

                $defaults[$key]['is_enabled'] =
                    $preference->is_enabled;

                $defaults[$key]['id'] =
                    $preference->id;

                $defaults[$key]['settings'] =
                    $preference->settings;
            }
        }

        return collect(array_values($defaults));
    }


    /**
     * Actualizar una preferencia de la organización.
     *
     * Si todavía no existe, se crea.
     */
    public function update(
        Organization $organization,
        string $type,
        string $channel,
        string $recipientType,
        bool $isEnabled
    ): OrganizationNotificationPreference {

        $this->validateType($type);

        $this->validateChannel($channel);

        $this->validateRecipient($recipientType);

        return OrganizationNotificationPreference::updateOrCreate(
            [
                'organization_id' => $organization->id,

                // Actualmente configuración general
                // de toda la organización.
                'branch_id' => null,

                'type' => $type,

                'channel' => $channel,

                'recipient_type' => $recipientType,
            ],
            [
                'is_enabled' => $isEnabled,
            ]
        );
    }


    /**
     * Defaults oficiales de ROMBI.
     *
     * Estos valores se utilizan cuando la organización
     * todavía no tiene una preferencia almacenada.
     */
    private function defaultPreferences(): array
    {
        $defaults = [];

        $types = [

            NotificationTypes::APPOINTMENT_CREATED => [
                'name' => 'Nueva cita',
                'description' => 'Notificación cuando se crea una nueva cita.',
            ],

            NotificationTypes::APPOINTMENT_CONFIRMED => [
                'name' => 'Cita confirmada',
                'description' => 'Notificación cuando una cita es confirmada.',
            ],

            NotificationTypes::APPOINTMENT_CANCELLED => [
                'name' => 'Cita cancelada',
                'description' => 'Notificación cuando una cita es cancelada.',
            ],

            NotificationTypes::APPOINTMENT_RESCHEDULED => [
                'name' => 'Cita reagendada',
                'description' => 'Notificación cuando una cita es reagendada.',
            ],

            /*NotificationTypes::APPOINTMENT_REMINDER => [
                'name' => 'Recordatorio de cita',
                'description' => 'Recordatorio antes de la fecha de la cita.',
            ],*/

        ];


        foreach ($types as $type => $metadata) {

            /*
             * Actualmente solamente Email.
             *
             * WhatsApp y SMS ya están contemplados
             * arquitectónicamente pero todavía no participan
             * en la configuración efectiva.
             */
            $channels = [
                NotificationChannels::EMAIL,
            ];


            foreach ($channels as $channel) {

                /*
                 * Cliente
                 */
                $clientKey = $this->preferenceKey(
                    type: $type,
                    channel: $channel,
                    recipientType: NotificationRecipients::CLIENT,
                );

                $defaults[$clientKey] = [

                    'id' => null,

                    'type' => $type,

                    'channel' => $channel,

                    'recipient_type' =>
                    NotificationRecipients::CLIENT,

                    'is_enabled' => true,

                    'settings' => null,

                    'name' => $metadata['name'],

                    'description' => $metadata['description'],
                ];


                /*
                 * Administrador / equipo
                 */
                $adminKey = $this->preferenceKey(
                    type: $type,
                    channel: $channel,
                    recipientType: NotificationRecipients::ADMIN,
                );

                $defaults[$adminKey] = [

                    'id' => null,

                    'type' => $type,

                    'channel' => $channel,

                    'recipient_type' =>
                    NotificationRecipients::ADMIN,

                    'is_enabled' => true,

                    'settings' => null,

                    'name' => $metadata['name'],

                    'description' => $metadata['description'],
                ];
            }
        }

        return $defaults;
    }


    /**
     * Genera una llave única para combinar
     * defaults + preferencias guardadas.
     */
    private function preferenceKey(
        string $type,
        string $channel,
        string $recipientType
    ): string {

        return "{$type}:{$channel}:{$recipientType}";
    }


    /**
     * Validar tipo de notificación.
     */
    private function validateType(string $type): void
    {
        $allowed = [

            NotificationTypes::APPOINTMENT_CREATED,

            NotificationTypes::APPOINTMENT_CONFIRMED,

            NotificationTypes::APPOINTMENT_CANCELLED,

            NotificationTypes::APPOINTMENT_RESCHEDULED,

            //NotificationTypes::APPOINTMENT_REMINDER,

        ];

        if (!in_array($type, $allowed, true)) {

            throw ValidationException::withMessages([
                'type' => 'El tipo de notificación no es válido.',
            ]);
        }
    }


    /**
     * Validar canal.
     */
    private function validateChannel(string $channel): void
    {
        $allowed = [

            NotificationChannels::EMAIL,

            NotificationChannels::WHATSAPP,

            NotificationChannels::SMS,

        ];

        if (!in_array($channel, $allowed, true)) {

            throw ValidationException::withMessages([
                'channel' => 'El canal de notificación no es válido.',
            ]);
        }
    }


    /**
     * Validar destinatario.
     */
    private function validateRecipient(string $recipientType): void
    {
        $allowed = [

            NotificationRecipients::CLIENT,

            NotificationRecipients::ADMIN,

        ];

        if (!in_array($recipientType, $allowed, true)) {

            throw ValidationException::withMessages([
                'recipient_type' =>
                'El destinatario no es válido.',
            ]);
        }
    }
}
