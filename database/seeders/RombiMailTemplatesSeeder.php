<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NotificationTemplate;

class RombiMailTemplatesSeeder extends Seeder
{
    public function run(): void
    {
        // ROMBI - Templates

        /*
        |--------------------------------------------------------------------------
        | Bienvenida / Cliente
        |--------------------------------------------------------------------------
        */
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'auth_welcome_user',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'rombi',
                'name' => 'ROMBI Welcome Email',
                'subject' => 'Confirma tu correo para comenzar con ROMBI',
                'body' => '
<h2>Hola {{name}}</h2>

<p>
    Ya creaste tu cuenta en <strong>ROMBI</strong>.
</p>

<p>
    Estás a unos pasos de empezar a recibir citas en tu negocio.
</p>

<p>
    Primero necesitamos confirmar tu correo electrónico:
</p>

<br>

<table cellpadding="0" cellspacing="0">
<tr>
<td align="center" bgcolor="#10b981" style="border-radius:6px;">
    <a href="{{verification_url}}" target="_blank"
        style="display:inline-block;padding:12px 20px;font-size:14px;color:#ffffff;text-decoration:none;font-weight:bold;">
        Confirmar mi correo
    </a>
</td>
</tr>
</table>

<br>

<p>
    Este paso solo toma unos segundos.
</p>
        ',
                'body_text' => '
Hola {{name}}

Ya creaste tu cuenta en ROMBI.

Confirma tu correo aquí:
{{verification_url}}
',
                'is_active' => true,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Notificación Registro / Interno
        |--------------------------------------------------------------------------
        */
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'auth_user_registered_internal',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'rombi',
                'name' => 'New User Internal',
                'subject' => 'Nuevo usuario registrado',
                'body' => '
<h2>Nuevo usuario en ROMBI</h2>

<p><strong>Nombre:</strong> {{name}}</p>
<p><strong>Email:</strong> {{email}}</p>
<p><strong>Fecha:</strong> {{date}}</p>
<p><strong>Hora:</strong> {{time}}</p>

<br>

<p>Revisar desde el panel si es necesario.</p>
        ',
                'body_text' => '
Nuevo usuario registrado

Nombre: {{name}}
Email: {{email}}
Fecha: {{date}}
Hora: {{time}}
        ',
                'is_active' => true,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Email confirmado / Cliente
        |--------------------------------------------------------------------------
        */
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'auth_email_verified',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'rombi',
                'name' => 'Email Verified',
                'subject' => 'Tu correo fue confirmado correctamente',
                'body' => '
<h2>Hola {{name}}</h2>

<p>
    Tu correo electrónico fue confirmado correctamente.
</p>

<p>
    Ahora puedes comenzar a configurar tu negocio y preparar tu agenda online.
</p>

<p>
    Te guiaremos paso a paso para que empieces a recibir citas.
</p>

<br>

<table cellpadding="0" cellspacing="0">
<tr>
<td align="center" bgcolor="#10b981" style="border-radius:6px;">
    <a href="{{onboarding_url}}" target="_blank"
        style="display:inline-block;padding:12px 20px;font-size:14px;color:#ffffff;text-decoration:none;font-weight:bold;">
        Continuar configuración
    </a>
</td>
</tr>
</table>
        ',
                'body_text' => '
Hola {{name}}

Tu correo fue confirmado correctamente.

Continúa configurando tu negocio aquí:

{{onboarding_url}}
        ',
                'is_active' => true,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Verificación / Cliente
        |--------------------------------------------------------------------------
        */
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'auth_verify_email',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'rombi',
                'name' => 'Verify Email',
                'subject' => 'Confirma tu correo',
                'body' => '
<h2>Hola {{name}}</h2>

<p>
    Para desbloquear todas las funciones de ROMBI necesitas confirmar tu correo.
</p>

<br>

<table cellpadding="0" cellspacing="0">
<tr>
<td align="center" bgcolor="#10b981" style="border-radius:6px;">
    <a href="{{verification_url}}" target="_blank"
        style="display:inline-block;padding:12px 20px;font-size:14px;color:#ffffff;text-decoration:none;font-weight:bold;">
        Verificar correo
    </a>
</td>
</tr>
</table>

<p>
    Este paso solo toma unos segundos.
</p>
        ',
                'body_text' => '
Hola {{name}}

Verifica tu correo aquí:
{{verification_url}}
        ',
                'is_active' => true,
            ]
        );



        /*
|--------------------------------------------------------------------------
| Autenticación - Restablecer contraseña
|--------------------------------------------------------------------------
*/
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'auth_password_reset',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'rombi',

                'name' => 'Restablecer contraseña',

                'subject' => 'Restablece tu contraseña de ROMBI',

                'body' => '

<h2
    style="
        margin:0 0 8px 0;
        font-size:24px;
        line-height:1.3;
        color:#111827;
    "
>
    Restablece tu contraseña
</h2>

<p
    style="
        margin:0 0 24px 0;
        color:#6b7280;
        font-size:15px;
    "
>
    Hola {{name}},
</p>

<p>
    Recibimos una solicitud para restablecer la contraseña de tu cuenta de
    <strong>ROMBI</strong>.
</p>

<p>
    Si realizaste esta solicitud, puedes crear una nueva contraseña utilizando
    el siguiente botón:
</p>

<table
    width="100%"
    cellpadding="0"
    cellspacing="0"
    style="margin:30px 0;"
>
<tr>
<td align="center">

<a
    href="{{reset_url}}"
    target="_blank"
    style="
        display:inline-block;
        padding:14px 28px;
        background:#10b981;
        color:#ffffff;
        text-decoration:none;
        border-radius:999px;
        font-size:15px;
        font-weight:700;
    "
>
    Restablecer contraseña
</a>

</td>
</tr>
</table>

<div
    style="
        background:#f9fafb;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:18px;
        margin:28px 0;
    "
>

<p
    style="
        margin:0 0 8px 0;
        font-weight:700;
        color:#111827;
    "
>
    ¿No solicitaste este cambio?
</p>

<p
    style="
        margin:0;
        color:#6b7280;
        font-size:14px;
        line-height:1.6;
    "
>
    No necesitas hacer nada. Puedes ignorar este correo y tu contraseña
    permanecerá sin cambios.
</p>

</div>

<p
    style="
        color:#6b7280;
        font-size:14px;
        line-height:1.6;
    "
>
    Por seguridad, este enlace es temporal. Si ya no funciona, puedes
    solicitar nuevamente el restablecimiento de tu contraseña desde ROMBI.
</p>

<div
    style="
        border-top:1px solid #e5e7eb;
        margin:30px 0 24px 0;
    "
>
</div>

<p
    style="
        margin-bottom:8px;
        font-size:13px;
        font-weight:700;
        color:#374151;
    "
>
    ¿El botón no funciona?
</p>

<p
    style="
        margin-top:0;
        font-size:12px;
        line-height:1.6;
        color:#6b7280;
        word-break:break-all;
    "
>
    Copia y pega el siguiente enlace en tu navegador:
</p>

<p
    style="
        margin:0;
        font-size:12px;
        line-height:1.6;
        word-break:break-all;
    "
>
    <a
        href="{{reset_url}}"
        style="
            color:#10b981;
            text-decoration:none;
        "
    >
        {{reset_url}}
    </a>
</p>

<p
    style="
        margin-top:32px;
        color:#9ca3af;
        font-size:13px;
        line-height:1.6;
    "
>
    Si tienes dudas o necesitas ayuda, puedes contactar al equipo de soporte
    de ROMBI.
</p>

',

                'body_text' => '

Restablece tu contraseña de ROMBI

Hola {{name}},

Recibimos una solicitud para restablecer la contraseña de tu cuenta de ROMBI.

Si realizaste esta solicitud, utiliza el siguiente enlace para crear una nueva contraseña:

{{reset_url}}

¿No solicitaste este cambio?

No necesitas hacer nada. Puedes ignorar este correo y tu contraseña permanecerá sin cambios.

Por seguridad, este enlace es temporal. Si ya no funciona, puedes solicitar nuevamente el restablecimiento de tu contraseña desde ROMBI.

Si tienes dudas o necesitas ayuda, puedes contactar al equipo de soporte de ROMBI.

',

                'is_active' => true,
            ]
        ); // Fin Template

        /*
        |--------------------------------------------------------------------------
        | Upgrade Plan / Cliente
        |--------------------------------------------------------------------------
        */
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'billing_plan_upgraded',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'rombi',
                'name' => 'Plan Upgraded',
                'subject' => 'Tu plan PRO ya está activo',
                'body' => '
<h2>Hola {{name}}</h2>

<p>
    Tu plan PRO ya está activo 🎉
</p>

<p>
    Ahora tienes acceso a más citas, mejor control de agenda y herramientas avanzadas.
</p>

<br>

<table cellpadding="0" cellspacing="0">
<tr>
<td align="center" bgcolor="#10b981" style="border-radius:6px;">
    <a href="{{dashboard_url}}" target="_blank"
        style="display:inline-block;padding:12px 20px;font-size:14px;color:#ffffff;text-decoration:none;font-weight:bold;">
        Ir a mi panel
    </a>
</td>
</tr>
</table>

<p>
    Aprovecha al máximo tu cuenta y sigue creciendo 🚀
</p>
        ',
                'body_text' => '
Hola {{name}}

Tu plan PRO ya está activo.

Accede aquí:
{{dashboard_url}}
        ',
                'is_active' => true,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Límite de Plan  / Cliente
        |--------------------------------------------------------------------------
        */
        NotificationTemplate::updateOrCreate(
            [
                'organization_id' => null,
                'type' => 'billing_limit_reached',
                'channel' => 'email',
            ],
            [
                'layout_type' => 'rombi',
                'name' => 'Limit Reached',
                'subject' => 'Has alcanzado el límite de tu plan',
                'body' => '
<h2>Hola {{name}}</h2>

<p>
    Has alcanzado el límite de citas de tu plan actual.
</p>

<p>
    Para seguir recibiendo clientes, puedes actualizar tu plan.
</p>

<br>

<table cellpadding="0" cellspacing="0">
<tr>
<td align="center" bgcolor="#10b981" style="border-radius:6px;">
    <a href="{{upgrade_url}}" target="_blank"
        style="display:inline-block;padding:12px 20px;font-size:14px;color:#ffffff;text-decoration:none;font-weight:bold;">
        Actualizar plan
    </a>
</td>
</tr>
</table>

<p>
    Da el siguiente paso cuando estés listo 🚀
</p>
        ',
                'body_text' => '
Hola {{name}}

Alcanzaste el límite de tu plan.

Actualiza aquí:
{{upgrade_url}}
        ',
                'is_active' => true,
            ]
        );
    }
}
