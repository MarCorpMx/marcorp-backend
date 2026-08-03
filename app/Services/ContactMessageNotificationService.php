<?php

namespace App\Services;

use App\Models\ContactMessage;

use Illuminate\Support\Str;

class ContactMessageNotificationService
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function sendCreated(ContactMessage $contact): void
    {
        $organization = $contact->organization;

        $data = $this->buildContactNotificationData(
            $contact
        );

        /*
        |--------------------------------------------------------------------------
        | AUTO RESPUESTA AL CLIENTE
        |--------------------------------------------------------------------------
        */

        $this->notificationService->trigger(

            type: 'contact_auto_reply',

            data: $data,

            organization: $organization,

            branch: null,

            recipient: $contact->email,

            recipientName: $contact->first_name,

            origin: 'website',

            notifiable: $contact,

            subsystemCode: 'web'
        );



        /*
        |--------------------------------------------------------------------------
        | NOTIFICACION INTERNA
        |--------------------------------------------------------------------------
        */

        $this->notificationService->trigger(

            type: 'contact_internal_notification',

            data: $data,

            organization: $organization,

            branch: null,

            recipient: null,

            recipientName: null,

            origin: 'website',

            notifiable: $contact,

            subsystemCode: 'web',

            applyNotificationRecipients: true
        );
    }

    protected function buildContactNotificationData(
        ContactMessage $contact
    ): array {

        return [

            'organization_name' => $contact->organization->name,

            'first_name' => $contact->first_name,

            'last_name' => $contact->last_name,

            'email' => $contact->email,

            'business_name' => $contact->business_name,

            'subject' => $contact->subject
                ?: 'Mensaje desde formulario de contacto',

            'phone' =>
            $contact->phone['internationalNumber']
                ?? $contact->phone['e164Number']
                ?? null,

            'services' => !empty($contact->services)
                ? implode(', ', $contact->services)
                : null,

            'message' => $contact->message,

            'custom_fields_html' => $this->buildCustomFieldsHtml(
                $contact->custom_fields ?? []
            ),

            'custom_fields_text' => $this->buildCustomFieldsText(
                $contact->custom_fields ?? []
            ),

        ];
    }

    protected function buildCustomFieldsHtml(array $fields): ?string
    {
        if (empty($fields)) {
            return null;
        }

        $html = '';

        foreach ($fields as $key => $value) {

            if ($value === null || $value === '') {
                continue;
            }

            $label = Str::headline($key);

            if (is_array($value)) {
                $value = implode(', ', $value);
            }

            $html .= "
<p>
<strong>{$label}:</strong> {$value}
</p>
";
        }

        return $html ?: null;
    }

    protected function buildCustomFieldsText(array $fields): ?string
    {
        if (empty($fields)) {
            return null;
        }

        $text = '';

        foreach ($fields as $key => $value) {

            if ($value === null || $value === '') {
                continue;
            }

            $label = Str::headline($key);

            if (is_array($value)) {
                $value = implode(', ', $value);
            }

            $text .= "{$label}: {$value}\n";
        }

        return trim($text);
    }
}
