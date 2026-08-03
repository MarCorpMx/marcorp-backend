<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NotificationTemplate;

class BusinessMailTemplatesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Auto contestación de mensaje (página web)
        |--------------------------------------------------------------------------
        */
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'contact_auto_reply',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'business',

                'name' => 'Default Contact Auto Reply',

                'subject' => 'Hemos recibido tu mensaje',

                'body' => '
<h2>Hola {{first_name}},</h2>

<p>
Gracias por contactar a <strong>{{organization_name}}</strong>.
</p>

<p>
Este correo confirma que hemos recibido correctamente tu mensaje.
</p>

{{#message}}

<div
style="
background:#f9fafb;
border:1px solid #e5e7eb;
border-radius:10px;
padding:18px;
margin:24px 0;
">

<p style="margin-top:0;">
<strong>Tu mensaje</strong>
</p>

<p style="margin-bottom:0;white-space:pre-line;">
{{message}}
</p>

</div>

{{/message}}

<p>
En caso de ser necesario, nos pondremos en contacto contigo utilizando la información que proporcionaste.
</p>

<p>
Gracias por tu interés.
</p>

<br>

<p>
Saludos,<br>
<strong>{{organization_name}}</strong>
</p>

<hr>

<p style="font-size:12px;color:#888;">
Este es un mensaje automático para confirmar la recepción de tu solicitud.
</p>
',

                'body_text' => '
Hola {{first_name}}

Gracias por contactar a {{organization_name}}.

Hemos recibido correctamente tu mensaje.

{{#message}}

Tu mensaje:

{{message}}

{{/message}}

En caso de ser necesario, nos pondremos en contacto contigo utilizando la información que proporcionaste.

Gracias por tu interés.

Saludos,
{{organization_name}}
',

                'is_active' => true,
            ]
        ); // Fin template

        /*
        |--------------------------------------------------------------------------
        | Notificación interna de correo (página web)
        |--------------------------------------------------------------------------
        */
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'contact_internal_notification',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'business',

                'name' => 'Default Internal Contact Notification',

                'subject' => 'Nuevo mensaje desde {{organization_name}}',

                'body' => '
                <h2>Nuevo mensaje recibido</h2>

<p><strong>Organización:</strong> {{organization_name}}</p>

<hr>

<p><strong>Nombre:</strong> {{first_name}} {{last_name}}</p>

<p><strong>Email:</strong> {{email}}</p>

{{#phone}}
<p><strong>Teléfono:</strong> {{phone}}</p>
{{/phone}}

{{#business_name}}
<p><strong>Empresa:</strong> {{business_name}}</p>
{{/business_name}}

<p><strong>Asunto:</strong> {{subject}}</p>

{{#services}}
<p><strong>Servicios:</strong> {{services}}</p>
{{/services}}

{{#custom_fields_html}}

<hr>

<h3>Información adicional</h3>

{{{custom_fields_html}}}

{{/custom_fields_html}}

<hr>

<h3>Mensaje</h3>

<div
style="
background:#f9fafb;
border:1px solid #e5e7eb;
border-radius:10px;
padding:18px;
white-space:pre-line;
">
{{message}}
</div>
        ',

                'body_text' => '
Nuevo mensaje recibido

Organización: {{organization_name}}

Nombre: {{first_name}} {{last_name}}
Email: {{email}}

{{#phone}}
Teléfono: {{phone}}
{{/phone}}

{{#business_name}}
Empresa: {{business_name}}
{{/business_name}}

Asunto: {{subject}}

{{#services}}
Servicios: {{services}}
{{/services}}

{{#custom_fields_text}}

Información adicional

{{custom_fields_text}}

{{/custom_fields_text}}

----------------------------------------

Mensaje:

{{message}}
        ',

                'is_active' => true,
            ]
        ); // Fin template

        /*
        |--------------------------------------------------------------------------
        | Cita - creada por Staff
        |--------------------------------------------------------------------------
        */
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'appointment_created_by_staff',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'business',
                'name' => 'Cita creada por el staff',
                'subject' => 'Tu cita ha sido agendada',
                'body' => '
<h2 style="margin-bottom:8px;">
    Tu cita ha sido agendada
</h2>

<p style="color:#6b7280;margin-top:0;">
    Hola {{friendly_name}},
</p>

<p>
El equipo de <strong>{{organization_name}}</strong> ha agendado una cita para ti.
</p>

<!-- RESUMEN PRINCIPAL -->

<div
    style="
        background:#f9fafb;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:18px;
        margin:24px 0;
    "
>

<p><strong>Servicio:</strong> {{service_name}}</p>
<p><strong>Modalidad:</strong> {{mode}}</p>
<p><strong>Duración:</strong> {{duration_label}}</p>
<p><strong>Fecha:</strong> {{date}}</p>
<p><strong>Hora:</strong> {{time}}</p>

{{#staff_name}}

<p><strong>Profesional:</strong> {{staff_name}}</p>
{{/staff_name}}

</div>

<!-- REFERENCIA -->

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<div
    style="
        display:inline-block;
        padding:14px 28px;
        border-radius:999px;
        background:#f3f4f6;
        color:#111827;
        font-weight:700;
        font-size:16px;
        letter-spacing:.5px;
    "
>
    Ref: {{reference_code}}
</div>

<p
    style="
        font-size:12px;
        color:#6b7280;
        margin-top:10px;
    "
>
    Guarda este código para soporte, cambios o consultas.
</p>

{{#manage_url}}

<div
    style="
        background:#f9fafb;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:18px;
        margin:24px 0;
        text-align:center;
    "
>

<p
    style="
        margin-top:0;
        color:#4b5563;
    "
>
    ¿Necesitas hacer algún cambio?
</p>

<a href="{{manage_url}}">
    Gestionar mi cita
</a>

<p
    style="
        font-size:12px;
        color:#9ca3af;
        margin-bottom:0;
    "
>
    Reagenda o cancela fácilmente cuando lo necesites.
</p>

</div>

{{/manage_url}}

</td>
</tr>
</table>

<!-- RESUMEN ECONÓMICO -->

<div
    style="
        background:#fafafa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
    Resumen
</h3>

<p><strong>Total:</strong> ${{final_price_formatted}}</p>

{{#deposit_amount}}

<p><strong>Anticipo:</strong> ${{deposit_amount}}</p>
{{/deposit_amount}}

</div>

{{#pet_name}}

<div
    style="
        background:#fafafa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
    Información de la mascota
</h3>

<p><strong>Nombre:</strong> {{pet_name}}</p>

{{#pet_species}}

<p><strong>Especie:</strong> {{pet_species}}</p>
{{/pet_species}}

{{#pet_breed}}

<p><strong>Raza:</strong> {{pet_breed}}</p>
{{/pet_breed}}

</div>

{{/pet_name}}

{{#meeting_url}}

<div
    style="
        background:#eff6ff;
        border-radius:12px;
        padding:20px;
        margin:28px 0;
        text-align:center;
    "
>

<h3 style="margin-top:0;">
    Sesión en línea
</h3>

<p style="color:#4b5563;">
    Utiliza el siguiente enlace para ingresar a tu sesión.
</p>

<a href="{{meeting_url}}"
style="
   display:inline-block;
   padding:14px 28px;
   background:#2563eb;
   color:#ffffff;
   text-decoration:none;
   border-radius:999px;
   font-size:14px;
   font-weight:600;
">
Ingresar a la sesión </a>

</div>

{{/meeting_url}}

{{#branch_address}}

<div
    style="
        background:#fafafa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
    Ubicación
</h3>

<p>
<strong>Sucursal:</strong> {{branch_name}}
</p>

<p>
{{branch_address}}
</p>

</div>

{{/branch_address}}

{{#directions_url}}

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<a href="{{directions_url}}"
style="
   display:inline-block;
   padding:14px 28px;
   background:#0f766e;
   color:#ffffff;
   text-decoration:none;
   border-radius:999px;
   font-size:14px;
   font-weight:600;
">
Cómo llegar </a>

</td>
</tr>
</table>

{{/directions_url}}

{{#maps_url}}

<p
    style="
        text-align:center;
        margin-top:12px;
    "
>
    <a
        href="{{maps_url}}"
        style="
            color:#6b7280;
            text-decoration:none;
            font-size:13px;
            font-weight:500;
        "
    >
        Ver ubicación en Google Maps →
    </a>
</p>

{{/maps_url}}

<p
    style="
        margin-top:32px;
        color:#6b7280;
        font-size:14px;
    "
>
    Conserva este correo para futuras consultas relacionadas con tu cita.
</p>
                ',

                'body_text' => '
Tu cita ha sido agendada

Hola {{friendly_name}}

El equipo de {{organization_name}} ha agendado una cita para ti.

DETALLES DE LA CITA

Servicio: {{service_name}}
Modalidad: {{mode}}
Duración: {{duration_label}}
Fecha: {{date}}
Hora: {{time}}

{{#staff_name}}
Profesional: {{staff_name}}
{{/staff_name}}

Referencia: {{reference_code}}

Guarda este código por si necesitas soporte o cambios.

{{#manage_url}}
GESTIONAR MI CITA

{{manage_url}}

Puedes reagendar o cancelar fácilmente.

{{/manage_url}}

RESUMEN

Total: ${{final_price_formatted}}

{{#deposit_amount}}
Anticipo: ${{deposit_amount}}
{{/deposit_amount}}

{{#pet_name}}
INFORMACIÓN DE LA MASCOTA

Nombre: {{pet_name}}

{{#pet_species}}
Especie: {{pet_species}}
{{/pet_species}}

{{#pet_breed}}
Raza: {{pet_breed}}
{{/pet_breed}}

{{/pet_name}}

{{#meeting_url}}
SESIÓN EN LÍNEA

Ingresa a tu sesión aquí:
{{meeting_url}}

{{/meeting_url}}

{{#branch_address}}
UBICACIÓN

Sucursal: {{branch_name}}

{{branch_address}}

{{/branch_address}}

{{#maps_url}}
Ver ubicación:
{{maps_url}}

{{/maps_url}}

{{#directions_url}}
Cómo llegar:
{{directions_url}}

{{/directions_url}}

Conserva este correo para futuras consultas relacionadas con tu cita.

        ',

                'is_active' => true,
            ]
        ); // Fin template

        /*
        |--------------------------------------------------------------------------
        | Cita - creada por cliente desde booking público
        |--------------------------------------------------------------------------
        */


        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'appointment_request_received',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'business',

                'name' => 'Solicitud de cita recibida',

                'subject' => 'Hemos recibido tu solicitud de cita',

                'body' => '

<h2 style="margin-bottom:8px;">
    Hemos recibido tu solicitud de cita
</h2>

<p style="color:#6b7280;margin-top:0;">
    Hola {{friendly_name}},
</p>

<p>
Hemos recibido correctamente tu solicitud de cita en
<strong>{{organization_name}}</strong>.
</p>

<p>
Nuestro equipo revisará la disponibilidad y la confirmará lo antes posible.
</p>

<div
    style="
        background:#FEF3C7;
        border:1px solid #FCD34D;
        border-radius:12px;
        padding:16px;
        margin:24px 0;
    "
>

<strong>Estado:</strong> Solicitud recibida

</div>

<!-- RESUMEN PRINCIPAL -->

<div
    style="
        background:#f9fafb;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:18px;
        margin:24px 0;
    "
>

<p><strong>Servicio:</strong> {{service_name}}</p>
<p><strong>Modalidad:</strong> {{mode}}</p>
<p><strong>Duración:</strong> {{duration_label}}</p>
<p><strong>Fecha:</strong> {{date}}</p>
<p><strong>Hora:</strong> {{time}}</p>

{{#staff_name}}
<p><strong>Profesional:</strong> {{staff_name}}</p>
{{/staff_name}}

</div>

{{#notes}}

<div
    style="
        background:#fafafa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Notas
</h3>

<p>
{{notes}}
</p>

</div>

{{/notes}}

<!-- REFERENCIA -->

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<div
    style="
        display:inline-block;
        padding:14px 28px;
        border-radius:999px;
        background:#f3f4f6;
        color:#111827;
        font-weight:700;
        font-size:16px;
        letter-spacing:.5px;
    "
>
    Ref: {{reference_code}}
</div>

<p
    style="
        font-size:12px;
        color:#6b7280;
        margin-top:10px;
    "
>
    Guarda este código para soporte, cambios o consultas.
</p>

{{#manage_url}}

<div
    style="
        background:#f9fafb;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:18px;
        margin:24px 0;
        text-align:center;
    "
>

<p
    style="
        margin-top:0;
        color:#4b5563;
    "
>
    ¿Necesitas hacer algún cambio?
</p>

<a href="{{manage_url}}">
    Gestionar mi cita
</a>

<p
    style="
        font-size:12px;
        color:#9ca3af;
        margin-bottom:0;
    "
>
    Desde aquí podrás reagendar o cancelar tu cita cuando lo necesites.
</p>

</div>

{{/manage_url}}

</td>
</tr>
</table>

<!-- RESUMEN ECONÓMICO -->

<div
    style="
        background:#fafafa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Resumen
</h3>

<p><strong>Total:</strong> ${{final_price_formatted}}</p>

{{#deposit_amount}}
<p><strong>Anticipo:</strong> ${{deposit_amount}}</p>
{{/deposit_amount}}

</div>

{{#pet_name}}

<div
    style="
        background:#fafafa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Información de la mascota
</h3>

<p><strong>Nombre:</strong> {{pet_name}}</p>

{{#pet_species}}
<p><strong>Especie:</strong> {{pet_species}}</p>
{{/pet_species}}

{{#pet_breed}}
<p><strong>Raza:</strong> {{pet_breed}}</p>
{{/pet_breed}}

</div>

{{/pet_name}}

{{#meeting_url}}

<div
    style="
        background:#eff6ff;
        border-radius:12px;
        padding:20px;
        margin:28px 0;
        text-align:center;
    "
>

<h3 style="margin-top:0;">
Sesión en línea
</h3>

<p style="color:#4b5563;">
Utiliza el siguiente enlace para ingresar a tu sesión.
</p>

<a href="{{meeting_url}}"
style="
display:inline-block;
padding:14px 28px;
background:#2563eb;
color:#ffffff;
text-decoration:none;
border-radius:999px;
font-size:14px;
font-weight:600;
">
Ingresar a la sesión
</a>

</div>

{{/meeting_url}}

{{#branch_address}}

<div
    style="
        background:#fafafa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Ubicación
</h3>

<p><strong>Sucursal:</strong> {{branch_name}}</p>

<p>{{branch_address}}</p>

</div>

{{/branch_address}}

{{#directions_url}}

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<a href="{{directions_url}}"
style="
display:inline-block;
padding:14px 28px;
background:#0f766e;
color:#ffffff;
text-decoration:none;
border-radius:999px;
font-size:14px;
font-weight:600;
">
Cómo llegar
</a>

</td>
</tr>
</table>

{{/directions_url}}

{{#maps_url}}

<p
style="
text-align:center;
margin-top:12px;
">
<a
href="{{maps_url}}"
style="
color:#6b7280;
text-decoration:none;
font-size:13px;
font-weight:500;
">
Ver ubicación en Google Maps →
</a>
</p>

{{/maps_url}}

<p
style="
margin-top:32px;
color:#6b7280;
font-size:14px;
">
Te notificaremos por correo tan pronto como tu cita sea confirmada o si fuera necesario realizar algún ajuste.
</p>
',

                'body_text' => '

Hemos recibido tu solicitud de cita

Hola {{friendly_name}}

Recibimos correctamente tu solicitud en {{organization_name}}.

Nuestro equipo la revisará y la confirmará lo antes posible.

ESTADO
Solicitud recibida

DETALLES DE LA CITA

Servicio: {{service_name}}
Modalidad: {{mode}}
Duración: {{duration_label}}
Fecha: {{date}}
Hora: {{time}}

{{#staff_name}}
Profesional: {{staff_name}}
{{/staff_name}}

{{#notes}}

NOTAS

{{notes}}

{{/notes}}

Referencia: {{reference_code}}

{{#manage_url}}

GESTIONAR MI CITA

{{manage_url}}

Puedes reagendar o cancelar fácilmente.

{{/manage_url}}

RESUMEN

Total: ${{final_price_formatted}}

{{#deposit_amount}}
Anticipo: ${{deposit_amount}}
{{/deposit_amount}}

{{#pet_name}}

INFORMACIÓN DE LA MASCOTA

Nombre: {{pet_name}}

{{#pet_species}}
Especie: {{pet_species}}
{{/pet_species}}

{{#pet_breed}}
Raza: {{pet_breed}}
{{/pet_breed}}

{{/pet_name}}

{{#meeting_url}}

SESIÓN EN LÍNEA

{{meeting_url}}

{{/meeting_url}}

{{#branch_address}}

UBICACIÓN

Sucursal: {{branch_name}}

{{branch_address}}

{{/branch_address}}

{{#maps_url}}

Google Maps:
{{maps_url}}

{{/maps_url}}

{{#directions_url}}

Cómo llegar:
{{directions_url}}

{{/directions_url}}

Te notificaremos cuando la cita sea confirmada.

',

                'is_active' => true,
            ]
        );



        // Fin template

        /*
        |--------------------------------------------------------------------------
        | Cita creada desde booking público - Notificación interna
        |--------------------------------------------------------------------------
        */
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'appointment_internal_notification',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'business',

                'name' => 'Nueva solicitud de cita',

                'subject' => 'Nueva solicitud de cita en {{organization_name}}',

                'body' => '

<h2 style="margin-bottom:8px;">
Nueva solicitud de cita
</h2>

<p style="color:#6b7280;margin-top:0;">
Se ha recibido una nueva solicitud de cita desde el sitio web.
</p>

<div
style="
background:#f9fafb;
border:1px solid #e5e7eb;
border-radius:12px;
padding:18px;
margin:24px 0;
">

<h3 style="margin-top:0;">
Información del cliente
</h3>

<p><strong>Nombre:</strong> {{display_name}}</p>

<p><strong>Email:</strong> {{email}}</p>

{{#phone}}
<p><strong>Teléfono:</strong> {{phone}}</p>
{{/phone}}

</div>

<div
style="
background:#f9fafb;
border:1px solid #e5e7eb;
border-radius:12px;
padding:18px;
margin:24px 0;
">

<h3 style="margin-top:0;">
Detalles de la cita
</h3>

<p><strong>Servicio:</strong> {{service_name}}</p>

<p><strong>Modalidad:</strong> {{mode}}</p>

<p><strong>Duración:</strong> {{duration_label}}</p>

<p><strong>Fecha:</strong> {{date}}</p>

<p><strong>Hora:</strong> {{time}}</p>

{{#pet_name}}

<hr style="border:none;border-top:1px solid #e5e7eb;margin:18px 0;">

<h3 style="margin-top:0;">
Mascota
</h3>

<p><strong>Nombre:</strong> {{pet_name}}</p>

{{#pet_species}}
<p><strong>Especie:</strong> {{pet_species}}</p>
{{/pet_species}}

{{#pet_breed}}
<p><strong>Raza:</strong> {{pet_breed}}</p>
{{/pet_breed}}

{{/pet_name}}

</div>

{{#notes}}

<div
style="
background:#fff7ed;
border:1px solid #fed7aa;
border-radius:12px;
padding:18px;
margin:28px 0;
">

<h3 style="margin-top:0;">
Notas del cliente
</h3>

<p style="margin-bottom:0;">
{{notes}}
</p>

</div>

{{/notes}}

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<div
style="
display:inline-block;
padding:14px 28px;
border-radius:999px;
background:#ecfdf5;
color:#065f46;
font-weight:700;
font-size:16px;
letter-spacing:.5px;
">
Ref: {{reference_code}}
</div>

<p
style="
font-size:12px;
color:#6b7280;
margin-top:10px;
">
Utiliza esta referencia para localizar rápidamente la cita.
</p>

</td>
</tr>
</table>

<table width="100%" cellpadding="0" cellspacing="0" style="margin-top:28px;">
<tr>
<td align="center">

{{#confirm_url}}

<a
href="{{confirm_url}}"
style="
display:inline-block;
padding:14px 28px;
background:#10b981;
color:#ffffff;
text-decoration:none;
border-radius:999px;
font-weight:600;
margin:0 8px 12px 8px;
">
Confirmar cita
</a>

{{/confirm_url}}

{{#cancel_url}}

<a
href="{{cancel_url}}"
style="
display:inline-block;
padding:14px 28px;
background:#ef4444;
color:#ffffff;
text-decoration:none;
border-radius:999px;
font-weight:600;
margin:0 8px 12px 8px;
">
Cancelar cita
</a>

{{/cancel_url}}

</td>
</tr>
</table>

{{#pro_tip}}

<div
style="
background:#eff6ff;
border:1px solid #bfdbfe;
border-radius:12px;
padding:18px;
margin-top:28px;
">

<h3 style="margin-top:0;">
Sugerencia
</h3>

<p style="margin-bottom:0;">
{{pro_tip}}
</p>

</div>

{{/pro_tip}}

',

                'body_text' => '

Nueva solicitud de cita

Se recibió una nueva solicitud desde el sitio web.

CLIENTE

Nombre: {{display_name}}

Email: {{email}}

{{#phone}}
Teléfono: {{phone}}
{{/phone}}

DETALLES DE LA CITA

Servicio: {{service_name}}

Modalidad: {{mode}}

Duración: {{duration_label}}

Fecha: {{date}}

Hora: {{time}}

{{#pet_name}}

MASCOTA

Nombre: {{pet_name}}

{{#pet_species}}
Especie: {{pet_species}}
{{/pet_species}}

{{#pet_breed}}
Raza: {{pet_breed}}
{{/pet_breed}}

{{/pet_name}}

{{#notes}}

NOTAS DEL CLIENTE

{{notes}}

{{/notes}}

Referencia: {{reference_code}}

{{#confirm_url}}

Confirmar cita:
{{confirm_url}}

{{/confirm_url}}

{{#cancel_url}}

Cancelar cita:
{{cancel_url}}

{{/cancel_url}}

{{#pro_tip}}

Sugerencia:

{{pro_tip}}

{{/pro_tip}}

',

                'is_active' => true,
            ]
        ); // Fin template 

        /*
        |--------------------------------------------------------------------------
        | Cita - Cancelación
        |--------------------------------------------------------------------------
        */
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'appointment_cancelled',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'business',

                'name' => 'Cita cancelada',

                'subject' => 'Tu cita ha sido cancelada',

                'body' => '

<h2 style="margin-bottom:8px;">
    Tu cita ha sido cancelada
</h2>

<p style="color:#6b7280;margin-top:0;">
    Hola {{friendly_name}},
</p>

<p>
La cita programada con <strong>{{organization_name}}</strong> ha sido cancelada.
</p>

<div
    style="
        background:#f9fafb;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:18px;
        margin:24px 0;
    "
>

<p><strong>Servicio:</strong> {{service_name}}</p>

<p><strong>Modalidad:</strong> {{mode}}</p>

<p><strong>Duración:</strong> {{duration_label}}</p>

<p><strong>Fecha:</strong> {{date}}</p>

<p><strong>Hora:</strong> {{time}}</p>

{{#staff_name}}
<p><strong>Profesional:</strong> {{staff_name}}</p>
{{/staff_name}}

</div>

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<div
    style="
        display:inline-block;
        padding:14px 28px;
        border-radius:999px;
        background:#f3f4f6;
        color:#111827;
        font-weight:700;
        font-size:16px;
        letter-spacing:.5px;
    "
>
    Ref: {{reference_code}}
</div>

<p
    style="
        font-size:12px;
        color:#6b7280;
        margin-top:10px;
    "
>
    Conserva este código por si necesitas soporte o realizar consultas.
</p>

</td>
</tr>
</table>

{{#cancellation_reason}}

<div
    style="
        background:#fff7ed;
        border:1px solid #fed7aa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Motivo de la cancelación
</h3>

<p style="margin-bottom:0;">
{{cancellation_reason}}
</p>

</div>

{{/cancellation_reason}}

<div
    style="
        background:#fafafa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
    Resumen
</h3>

<p><strong>Total:</strong> ${{final_price_formatted}}</p>

{{#deposit_amount}}
<p><strong>Anticipo:</strong> ${{deposit_amount}}</p>
{{/deposit_amount}}

</div>

{{#pet_name}}

<div
    style="
        background:#fafafa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Información de la mascota
</h3>

<p><strong>Nombre:</strong> {{pet_name}}</p>

{{#pet_species}}
<p><strong>Especie:</strong> {{pet_species}}</p>
{{/pet_species}}

{{#pet_breed}}
<p><strong>Raza:</strong> {{pet_breed}}</p>
{{/pet_breed}}

</div>

{{/pet_name}}

{{#branch_address}}

<div
    style="
        background:#fafafa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Ubicación
</h3>

<p>
<strong>Sucursal:</strong> {{branch_name}}
</p>

<p>
{{branch_address}}
</p>

</div>

{{/branch_address}}

{{#booking_url}}

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<p
    style="
        margin-bottom:18px;
        color:#4b5563;
    "
>
¿Deseas agendar una nueva cita?
</p>

<a href="{{booking_url}}"
style="
   display:inline-block;
   padding:14px 28px;
   background:#10b981;
   color:#ffffff;
   text-decoration:none;
   border-radius:999px;
   font-size:14px;
   font-weight:600;
">
Agendar nueva cita
</a>

</td>
</tr>
</table>

{{/booking_url}}

<p
    style="
        margin-top:32px;
        color:#6b7280;
        font-size:14px;
    "
>
Esperamos poder atenderte en una próxima ocasión.
</p>

',

                'body_text' => '

Tu cita ha sido cancelada

Hola {{friendly_name}}

La cita programada con {{organization_name}} ha sido cancelada.

DETALLES

Servicio: {{service_name}}
Modalidad: {{mode}}
Duración: {{duration_label}}
Fecha: {{date}}
Hora: {{time}}

{{#staff_name}}
Profesional: {{staff_name}}
{{/staff_name}}

Referencia: {{reference_code}}

{{#cancellation_reason}}

MOTIVO DE LA CANCELACIÓN

{{cancellation_reason}}

{{/cancellation_reason}}

RESUMEN

Total: ${{final_price_formatted}}

{{#deposit_amount}}
Anticipo: ${{deposit_amount}}
{{/deposit_amount}}

{{#pet_name}}

INFORMACIÓN DE LA MASCOTA

Nombre: {{pet_name}}

{{#pet_species}}
Especie: {{pet_species}}
{{/pet_species}}

{{#pet_breed}}
Raza: {{pet_breed}}
{{/pet_breed}}

{{/pet_name}}

{{#branch_address}}

UBICACIÓN

Sucursal: {{branch_name}}

{{branch_address}}

{{/branch_address}}

{{#booking_url}}

Agenda nuevamente aquí:

{{booking_url}}

{{/booking_url}}

Esperamos poder atenderte nuevamente.

',

                'is_active' => true,
            ]
        ); // Fin template


        /*
        |--------------------------------------------------------------------------
        | Cita - Cliente canceló cita (Notificación interna)
        |--------------------------------------------------------------------------
        */
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'appointment_client_cancelled',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'business',

                'name' => 'Cliente canceló cita',

                'subject' => 'Un cliente canceló una cita',

                'body' => '

<h2 style="margin-bottom:8px;">
    El cliente canceló una cita
</h2>

<p style="color:#6b7280;margin-top:0;">
    Se registró una cancelación realizada por el cliente.
</p>

<div
    style="
        background:#f9fafb;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:18px;
        margin:24px 0;
    "
>

<h3 style="margin-top:0;">
Cliente
</h3>

<p><strong>Nombre:</strong> {{full_name}}</p>

<p><strong>Email:</strong> {{email}}</p>

{{#phone}}
<p><strong>Teléfono:</strong> {{phone}}</p>
{{/phone}}

</div>

<div
    style="
        background:#f9fafb;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:18px;
        margin:24px 0;
    "
>

<h3 style="margin-top:0;">
Cita cancelada
</h3>

<p><strong>Servicio:</strong> {{service_name}}</p>

<p><strong>Modalidad:</strong> {{mode}}</p>

<p><strong>Duración:</strong> {{duration_label}}</p>

<p><strong>Fecha:</strong> {{date}}</p>

<p><strong>Hora:</strong> {{time}}</p>

{{#staff_name}}
<p><strong>Profesional:</strong> {{staff_name}}</p>
{{/staff_name}}

</div>

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<div
    style="
        display:inline-block;
        padding:14px 28px;
        border-radius:999px;
        background:#f3f4f6;
        color:#111827;
        font-weight:700;
        font-size:16px;
        letter-spacing:.5px;
    "
>
    Ref: {{reference_code}}
</div>

</td>
</tr>
</table>

{{#note}}

<div
    style="
        background:#fff7ed;
        border:1px solid #fed7aa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Motivo proporcionado por el cliente
</h3>

<p style="margin-bottom:0;">
{{note}}
</p>

</div>

{{/note}}

{{#pet_name}}

<div
    style="
        background:#fafafa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Información de la mascota
</h3>

<p><strong>Nombre:</strong> {{pet_name}}</p>

{{#pet_species}}
<p><strong>Especie:</strong> {{pet_species}}</p>
{{/pet_species}}

{{#pet_breed}}
<p><strong>Raza:</strong> {{pet_breed}}</p>
{{/pet_breed}}

</div>

{{/pet_name}}

<p
    style="
        margin-top:32px;
        color:#6b7280;
        font-size:14px;
    "
>
La cita quedó cancelada y el horario ya puede utilizarse para nuevas reservaciones.
</p>

',

                'body_text' => '

El cliente canceló una cita

CLIENTE

Nombre: {{full_name}}
Email: {{email}}

{{#phone}}
Teléfono: {{phone}}
{{/phone}}

CITA

Servicio: {{service_name}}
Modalidad: {{mode}}
Duración: {{duration_label}}
Fecha: {{date}}
Hora: {{time}}

{{#staff_name}}
Profesional: {{staff_name}}
{{/staff_name}}

Referencia: {{reference_code}}

{{#note}}

MOTIVO DEL CLIENTE

{{note}}

{{/note}}

{{#pet_name}}

INFORMACIÓN DE LA MASCOTA

Nombre: {{pet_name}}

{{#pet_species}}
Especie: {{pet_species}}
{{/pet_species}}

{{#pet_breed}}
Raza: {{pet_breed}}
{{/pet_breed}}

{{/pet_name}}

La cita quedó cancelada y el horario está disponible nuevamente.

',

                'is_active' => true,
            ]
        );
        // Fin template


        /*
        |--------------------------------------------------------------------------
        | Cita - Confirmada
        |--------------------------------------------------------------------------
        */
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'appointment_confirmed',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'business',

                'name' => 'Cita confirmada',

                'subject' => 'Tu cita ha sido confirmada',

                'body' => '

<h2 style="margin-bottom:8px;">
    Tu cita ha sido confirmada
</h2>

<p style="color:#6b7280;margin-top:0;">
    Hola {{friendly_name}},
</p>

<p>
Excelente noticia.
<strong>{{organization_name}}</strong> ha confirmado tu cita.
</p>

<div
    style="
        background:#DCFCE7;
        border:1px solid #86EFAC;
        border-radius:12px;
        padding:16px;
        margin:24px 0;
    "
>

<strong>Estado:</strong> Confirmada ✅

</div>

<!-- RESUMEN -->

<div
    style="
        background:#f9fafb;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:18px;
        margin:24px 0;
    "
>

<p><strong>Servicio:</strong> {{service_name}}</p>
<p><strong>Modalidad:</strong> {{mode}}</p>
<p><strong>Duración:</strong> {{duration_label}}</p>
<p><strong>Fecha:</strong> {{date}}</p>
<p><strong>Hora:</strong> {{time}}</p>

{{#staff_name}}
<p><strong>Profesional:</strong> {{staff_name}}</p>
{{/staff_name}}

</div>

{{#notes}}

<div
    style="
        background:#fafafa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Notas
</h3>

<p>
{{notes}}
</p>

</div>

{{/notes}}

<!-- REFERENCIA -->

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<div
    style="
        display:inline-block;
        padding:14px 28px;
        border-radius:999px;
        background:#f3f4f6;
        color:#111827;
        font-weight:700;
        font-size:16px;
        letter-spacing:.5px;
    "
>
Ref: {{reference_code}}
</div>

<p
style="
font-size:12px;
color:#6b7280;
margin-top:10px;
">
Guarda este código para soporte, cambios o consultas.
</p>

{{#manage_url}}

<div
style="
background:#f9fafb;
border:1px solid #e5e7eb;
border-radius:12px;
padding:18px;
margin:24px 0;
text-align:center;
">

<p
style="
margin-top:0;
color:#4b5563;
">
¿Necesitas hacer algún cambio?
</p>

<a href="{{manage_url}}">
Gestionar mi cita
</a>

<p
style="
font-size:12px;
color:#9ca3af;
margin-bottom:0;
">
Puedes reagendar o cancelar tu cita cuando lo necesites.
</p>

</div>

{{/manage_url}}

</td>
</tr>
</table>

<!-- RESUMEN -->

<div
style="
background:#fafafa;
border-radius:12px;
padding:18px;
margin:28px 0;
">

<h3 style="margin-top:0;">
Resumen
</h3>

<p><strong>Total:</strong> ${{final_price_formatted}}</p>

{{#deposit_amount}}
<p><strong>Anticipo:</strong> ${{deposit_amount}}</p>
{{/deposit_amount}}

</div>

{{#pet_name}}

<div
style="
background:#fafafa;
border-radius:12px;
padding:18px;
margin:28px 0;
">

<h3 style="margin-top:0;">
Información de la mascota
</h3>

<p><strong>Nombre:</strong> {{pet_name}}</p>

{{#pet_species}}
<p><strong>Especie:</strong> {{pet_species}}</p>
{{/pet_species}}

{{#pet_breed}}
<p><strong>Raza:</strong> {{pet_breed}}</p>
{{/pet_breed}}

</div>

{{/pet_name}}

{{#meeting_url}}

<div
style="
background:#eff6ff;
border-radius:12px;
padding:20px;
margin:28px 0;
text-align:center;
">

<h3 style="margin-top:0;">
Sesión en línea
</h3>

<p style="color:#4b5563;">
Utiliza el siguiente enlace para ingresar a tu sesión.
</p>

<a href="{{meeting_url}}"
style="
display:inline-block;
padding:14px 28px;
background:#2563eb;
color:#ffffff;
text-decoration:none;
border-radius:999px;
font-size:14px;
font-weight:600;
">
Ingresar a la sesión
</a>

</div>

{{/meeting_url}}

{{#branch_address}}

<div
style="
background:#fafafa;
border-radius:12px;
padding:18px;
margin:28px 0;
">

<h3 style="margin-top:0;">
Ubicación
</h3>

<p><strong>Sucursal:</strong> {{branch_name}}</p>

<p>{{branch_address}}</p>

</div>

{{/branch_address}}

{{#directions_url}}

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<a href="{{directions_url}}"
style="
display:inline-block;
padding:14px 28px;
background:#0f766e;
color:#ffffff;
text-decoration:none;
border-radius:999px;
font-size:14px;
font-weight:600;
">
Cómo llegar
</a>

</td>
</tr>
</table>

{{/directions_url}}

{{#maps_url}}

<p
style="
text-align:center;
margin-top:12px;
">

<a
href="{{maps_url}}"
style="
color:#6b7280;
text-decoration:none;
font-size:13px;
font-weight:500;
">
Ver ubicación en Google Maps →
</a>

</p>

{{/maps_url}}

{{#pro_tip}}

<div
style="
background:#F8FAFC;
border-left:4px solid #10B981;
padding:16px;
margin-top:30px;
border-radius:8px;
">

{{pro_tip}}

</div>

{{/pro_tip}}

<p
style="
margin-top:32px;
color:#6b7280;
font-size:14px;
">
Te esperamos. Será un gusto atenderte.
</p>
',

                'body_text' => '

Tu cita ha sido confirmada

Hola {{friendly_name}}

{{organization_name}} ha confirmado tu cita.

ESTADO

Confirmada

DETALLES

Servicio: {{service_name}}
Modalidad: {{mode}}
Duración: {{duration_label}}
Fecha: {{date}}
Hora: {{time}}

{{#staff_name}}
Profesional: {{staff_name}}
{{/staff_name}}

{{#notes}}

NOTAS

{{notes}}

{{/notes}}

Referencia: {{reference_code}}

{{#manage_url}}

Gestionar mi cita

{{manage_url}}

{{/manage_url}}

RESUMEN

Total: ${{final_price_formatted}}

{{#deposit_amount}}
Anticipo: ${{deposit_amount}}
{{/deposit_amount}}

{{#pet_name}}

MASCOTA

Nombre: {{pet_name}}

{{#pet_species}}
Especie: {{pet_species}}
{{/pet_species}}

{{#pet_breed}}
Raza: {{pet_breed}}
{{/pet_breed}}

{{/pet_name}}

{{#meeting_url}}

SESIÓN EN LÍNEA

{{meeting_url}}

{{/meeting_url}}

{{#branch_address}}

UBICACIÓN

Sucursal: {{branch_name}}

{{branch_address}}

{{/branch_address}}

{{#maps_url}}

Google Maps:
{{maps_url}}

{{/maps_url}}

{{#directions_url}}

Cómo llegar:
{{directions_url}}

{{/directions_url}}

{{pro_tip}}

Te esperamos.

',

                'is_active' => true,
            ]
        ); // Fin template


        /*
        |--------------------------------------------------------------------------
        | Cita - Reagendada (Notificación a cliente)
        |--------------------------------------------------------------------------
        */
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'appointment_rescheduled',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'business',

                'name' => 'Cita reagendada',

                'subject' => 'Tu cita ha sido reagendada',

                'body' => '

<h2 style="margin-bottom:8px;">
    Tu cita fue reagendada
</h2>

<p style="color:#6b7280;margin-top:0;">
    Hola {{friendly_name}},
</p>

<p>
La cita con <strong>{{organization_name}}</strong> fue actualizada correctamente.
</p>

<div
    style="
        background:#f9fafb;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:18px;
        margin:24px 0;
    "
>

<p><strong>Servicio:</strong> {{service_name}}</p>

<p><strong>Modalidad:</strong> {{mode}}</p>

<p><strong>Duración:</strong> {{duration_label}}</p>

<p><strong>Nueva fecha:</strong> {{date}}</p>

<p><strong>Nueva hora:</strong> {{time}}</p>

{{#staff_name}}
<p><strong>Profesional:</strong> {{staff_name}}</p>
{{/staff_name}}

</div>

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<div
    style="
        display:inline-block;
        padding:14px 28px;
        border-radius:999px;
        background:#ecfdf5;
        color:#065f46;
        font-weight:700;
        font-size:16px;
        letter-spacing:.5px;
    "
>
    Ref: {{reference_code}}
</div>

<p
    style="
        font-size:12px;
        color:#6b7280;
        margin-top:10px;
    "
>
Conserva este código por si necesitas soporte o realizar consultas.
</p>

</td>
</tr>
</table>

{{#reschedule_reason}}

<div
    style="
        background:#eff6ff;
        border:1px solid #bfdbfe;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Motivo del cambio
</h3>

<p style="margin-bottom:0;">
{{reschedule_reason}}
</p>

</div>

{{/reschedule_reason}}

<div
    style="
        background:#fafafa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Resumen
</h3>

<p><strong>Total:</strong> ${{final_price_formatted}}</p>

{{#deposit_amount}}
<p><strong>Anticipo:</strong> ${{deposit_amount}}</p>
{{/deposit_amount}}

</div>

{{#pet_name}}

<div
    style="
        background:#fafafa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Información de la mascota
</h3>

<p><strong>Nombre:</strong> {{pet_name}}</p>

{{#pet_species}}
<p><strong>Especie:</strong> {{pet_species}}</p>
{{/pet_species}}

{{#pet_breed}}
<p><strong>Raza:</strong> {{pet_breed}}</p>
{{/pet_breed}}

</div>

{{/pet_name}}

{{#meeting_url}}

<div
    style="
        background:#eff6ff;
        border:1px solid #bfdbfe;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Reunión en línea
</h3>

<p>
Tu enlace de acceso sigue siendo el mismo:
</p>

<p style="word-break:break-all;">
<a href="{{meeting_url}}">
{{meeting_url}}
</a>
</p>

</div>

{{/meeting_url}}

{{#branch_address}}

<div
    style="
        background:#fafafa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Ubicación
</h3>

<p>
<strong>Sucursal:</strong> {{branch_name}}
</p>

<p>
{{branch_address}}
</p>

{{#maps_url}}

<p style="margin-top:18px;">
<a
href="{{maps_url}}"
style="
display:inline-block;
padding:10px 18px;
background:#10b981;
color:#fff;
text-decoration:none;
border-radius:999px;
font-size:13px;
font-weight:600;
">
Ver ubicación
</a>
</p>

{{/maps_url}}

</div>

{{/branch_address}}

{{#manage_url}}

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<p
style="
margin-bottom:18px;
color:#4b5563;
">
Si necesitas realizar otro cambio, puedes administrar tu cita desde aquí.
</p>

<a href="{{manage_url}}"
style="
display:inline-block;
padding:14px 28px;
background:#10b981;
color:#ffffff;
text-decoration:none;
border-radius:999px;
font-size:14px;
font-weight:600;
">
Gestionar mi cita
</a>

</td>
</tr>
</table>

{{/manage_url}}

<p
style="
margin-top:32px;
color:#6b7280;
font-size:14px;
">
Te esperamos en la fecha y horario actualizados.
</p>

',

                'body_text' => '

Tu cita fue reagendada

Hola {{friendly_name}}

La cita con {{organization_name}} fue actualizada correctamente.

DETALLES

Servicio: {{service_name}}
Modalidad: {{mode}}
Duración: {{duration_label}}
Nueva fecha: {{date}}
Nueva hora: {{time}}

{{#staff_name}}
Profesional: {{staff_name}}
{{/staff_name}}

Referencia: {{reference_code}}

{{#reschedule_reason}}

MOTIVO DEL CAMBIO

{{reschedule_reason}}

{{/reschedule_reason}}

RESUMEN

Total: ${{final_price_formatted}}

{{#deposit_amount}}
Anticipo: ${{deposit_amount}}
{{/deposit_amount}}

{{#pet_name}}

INFORMACIÓN DE LA MASCOTA

Nombre: {{pet_name}}

{{#pet_species}}
Especie: {{pet_species}}
{{/pet_species}}

{{#pet_breed}}
Raza: {{pet_breed}}
{{/pet_breed}}

{{/pet_name}}

{{#meeting_url}}

REUNIÓN EN LÍNEA

{{meeting_url}}

{{/meeting_url}}

{{#branch_address}}

UBICACIÓN

Sucursal: {{branch_name}}

{{branch_address}}

{{/branch_address}}

{{#manage_url}}

Gestionar cita:

{{manage_url}}

{{/manage_url}}

Te esperamos en la fecha y horario actualizados.

',

                'is_active' => true,
            ]
        ); // Fin template

        /*
        |--------------------------------------------------------------------------
        | Cita - Cliente reagendó (Notificación interna)
        |--------------------------------------------------------------------------
        */
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'appointment_reschedule_requested',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'business',

                'name' => 'Cliente reagendó su cita',

                'subject' => 'Un cliente solicitó reagendar una cita',

                'body' => '

<h2 style="margin-bottom:8px;">
    Solicitud de cambio de horario
</h2>

<p style="color:#6b7280;margin-top:0;">
El siguiente cliente solicitó reagendar su cita.
</p>

<div
    style="
        background:#f9fafb;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:18px;
        margin:24px 0;
    "
>

<h3 style="margin-top:0;">
Cliente
</h3>

<p><strong>Nombre:</strong> {{full_name}}</p>

<p><strong>Email:</strong> {{email}}</p>

{{#phone}}
<p><strong>Teléfono:</strong> {{phone}}</p>
{{/phone}}

</div>

<div
    style="
        background:#f9fafb;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:18px;
        margin:24px 0;
    "
>

<h3 style="margin-top:0;">
Nuevo horario solicitado
</h3>

<p><strong>Servicio:</strong> {{service_name}}</p>

<p><strong>Modalidad:</strong> {{mode}}</p>

<p><strong>Duración:</strong> {{duration_label}}</p>

<p><strong>Fecha:</strong> {{date}}</p>

<p><strong>Hora:</strong> {{time}}</p>

{{#staff_name}}
<p><strong>Profesional:</strong> {{staff_name}}</p>
{{/staff_name}}

</div>

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<div
    style="
        display:inline-block;
        padding:14px 28px;
        border-radius:999px;
        background:#ecfdf5;
        color:#065f46;
        font-weight:700;
        font-size:16px;
        letter-spacing:.5px;
    "
>
Ref: {{reference_code}}
</div>

</td>
</tr>
</table>

{{#reschedule_reason}}

<div
    style="
        background:#eff6ff;
        border:1px solid #bfdbfe;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Motivo del cliente
</h3>

<p style="margin-bottom:0;">
{{reschedule_reason}}
</p>

</div>

{{/reschedule_reason}}

{{#note}}

<div
    style="
        background:#fafafa;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<h3 style="margin-top:0;">
Detalle del cambio
</h3>

<p style="white-space:pre-line;margin-bottom:0;">
{{note}}
</p>

</div>

{{/note}}

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

{{#confirm_url}}

<a
href="{{confirm_url}}"
style="
display:inline-block;
padding:14px 26px;
background:#10b981;
color:#ffffff;
text-decoration:none;
border-radius:999px;
font-weight:600;
margin:0 8px 12px 8px;
">
Aceptar nuevo horario
</a>

{{/confirm_url}}

{{#cancel_url}}

<a
href="{{cancel_url}}"
style="
display:inline-block;
padding:14px 26px;
background:#ef4444;
color:#ffffff;
text-decoration:none;
border-radius:999px;
font-weight:600;
margin:0 8px 12px 8px;
">
Cancelar cita
</a>

{{/cancel_url}}

</td>
</tr>
</table>

<p
style="
margin-top:24px;
color:#6b7280;
font-size:14px;
">
Puedes aceptar el nuevo horario solicitado o cancelar definitivamente la cita.
</p>

',

                'body_text' => '

Solicitud de cambio de horario

El cliente solicitó reagendar su cita.

CLIENTE

Nombre: {{full_name}}

Email: {{email}}

{{#phone}}
Teléfono: {{phone}}
{{/phone}}

NUEVO HORARIO

Servicio: {{service_name}}

Modalidad: {{mode}}

Duración: {{duration_label}}

Fecha: {{date}}

Hora: {{time}}

{{#staff_name}}
Profesional: {{staff_name}}
{{/staff_name}}

Referencia: {{reference_code}}

{{#reschedule_reason}}

MOTIVO

{{reschedule_reason}}

{{/reschedule_reason}}

{{#note}}

DETALLE

{{note}}

{{/note}}

{{#confirm_url}}

Aceptar nuevo horario:

{{confirm_url}}

{{/confirm_url}}

{{#cancel_url}}

Cancelar cita:

{{cancel_url}}

{{/cancel_url}}

',

                'is_active' => true,
            ]
        ); // Fin template

        /*
|--------------------------------------------------------------------------
| Cita - Propuesta de cambio de horario
|--------------------------------------------------------------------------
*/
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'appointment_reschedule_proposed',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'business',

                'name' => 'Propuesta de cambio de horario',

                'subject' => 'Te proponemos un nuevo horario para tu cita',

                'body' => '

<h2 style="margin-bottom:8px;">
    Propuesta de nuevo horario
</h2>

<p style="color:#6b7280;margin-top:0;">
    Hola {{friendly_name}},
</p>

<p>
En <strong>{{organization_name}}</strong> necesitamos modificar el horario de tu cita.
</p>

<p>
Te proponemos el siguiente horario:
</p>

<div
    style="
        background:#f9fafb;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:18px;
        margin:24px 0;
    "
>

<p><strong>Servicio:</strong> {{service_name}}</p>

<p><strong>Modalidad:</strong> {{mode}}</p>

<p><strong>Duración:</strong> {{duration_label}}</p>

<p><strong>Nueva fecha:</strong> {{date}}</p>

<p><strong>Nueva hora:</strong> {{time}}</p>

{{#staff_name}}
<p><strong>Profesional:</strong> {{staff_name}}</p>
{{/staff_name}}

</div>

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<div
style="
display:inline-block;
padding:14px 28px;
border-radius:999px;
background:#ecfdf5;
color:#065f46;
font-weight:700;
font-size:16px;
letter-spacing:.5px;
">
Ref: {{reference_code}}
</div>

<p
style="
font-size:12px;
color:#6b7280;
margin-top:10px;
">
Conserva este código para cualquier consulta relacionada con tu cita.
</p>

</td>
</tr>
</table>

{{#reschedule_reason}}

<div
style="
background:#eff6ff;
border:1px solid #bfdbfe;
border-radius:12px;
padding:18px;
margin:28px 0;
">

<h3 style="margin-top:0;">
Motivo del cambio
</h3>

<p style="margin-bottom:0;">
{{reschedule_reason}}
</p>

</div>

{{/reschedule_reason}}

{{#meeting_url}}

<div
style="
background:#eff6ff;
border:1px solid #bfdbfe;
border-radius:12px;
padding:18px;
margin:28px 0;
">

<h3 style="margin-top:0;">
Reunión en línea
</h3>

<p>
Si aceptas este cambio, conservarás el mismo enlace de acceso:
</p>

<p style="word-break:break-all;">
<a href="{{meeting_url}}">
{{meeting_url}}
</a>
</p>

</div>

{{/meeting_url}}

{{#branch_address}}

<div
style="
background:#fafafa;
border-radius:12px;
padding:18px;
margin:28px 0;
">

<h3 style="margin-top:0;">
Ubicación
</h3>

<p><strong>Sucursal:</strong> {{branch_name}}</p>

<p>{{branch_address}}</p>

{{#maps_url}}

<p style="margin-top:18px;">

<a
href="{{maps_url}}"
style="
display:inline-block;
padding:10px 18px;
background:#10b981;
color:#ffffff;
text-decoration:none;
border-radius:999px;
font-size:13px;
font-weight:600;
">
Ver ubicación
</a>

</p>

{{/maps_url}}

</div>

{{/branch_address}}

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

{{#confirm_url}}

<a
href="{{confirm_url}}"
style="
display:inline-block;
padding:14px 26px;
background:#10b981;
color:#ffffff;
text-decoration:none;
border-radius:999px;
font-weight:600;
margin:0 8px 12px 8px;
">
Aceptar nuevo horario
</a>

{{/confirm_url}}

{{#cancel_url}}

<a
href="{{cancel_url}}"
style="
display:inline-block;
padding:14px 26px;
background:#ef4444;
color:#ffffff;
text-decoration:none;
border-radius:999px;
font-weight:600;
margin:0 8px 12px 8px;
">
Cancelar cita
</a>

{{/cancel_url}}

</td>
</tr>
</table>

{{#manage_url}}

<p
style="
margin-top:18px;
text-align:center;
">

<a
href="{{manage_url}}"
style="
color:#10b981;
text-decoration:none;
font-weight:600;
">
Administrar mi cita
</a>

</p>

{{/manage_url}}

<p
style="
margin-top:32px;
color:#6b7280;
font-size:14px;
">
Si el nuevo horario te funciona, confírmalo usando el botón correspondiente. En caso contrario, puedes cancelar la cita o comunicarte directamente con nosotros.
</p>

',

                'body_text' => '

Propuesta de nuevo horario

Hola {{friendly_name}}

{{organization_name}} propone modificar el horario de tu cita.

DETALLES

Servicio: {{service_name}}

Modalidad: {{mode}}

Duración: {{duration_label}}

Nueva fecha: {{date}}

Nueva hora: {{time}}

{{#staff_name}}
Profesional: {{staff_name}}
{{/staff_name}}

Referencia: {{reference_code}}

{{#reschedule_reason}}

MOTIVO DEL CAMBIO

{{reschedule_reason}}

{{/reschedule_reason}}

{{#meeting_url}}

REUNIÓN EN LÍNEA

{{meeting_url}}

{{/meeting_url}}

{{#branch_address}}

UBICACIÓN

Sucursal: {{branch_name}}

{{branch_address}}

{{/branch_address}}

{{#confirm_url}}

Aceptar nuevo horario:

{{confirm_url}}

{{/confirm_url}}

{{#cancel_url}}

Cancelar cita:

{{cancel_url}}

{{/cancel_url}}

{{#manage_url}}

Administrar cita:

{{manage_url}}

{{/manage_url}}

',

                'is_active' => true,
            ]
        ); // Fin template
    }
}
