<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NotificationTemplate;

use App\Models\Organization;

class InternalMailTemplatesSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Marcorp
        |--------------------------------------------------------------------------
        */
        $marcorp = Organization::where('slug', 'marcorp')->first();

        if ($marcorp) {
            NotificationTemplate::updateOrCreate(
                [
                    'organization_id' => $marcorp->id,
                    'type' => 'contact_auto_reply',
                    'channel' => 'email',
                ],
                [
                    'layout_type' => 'business',

                    'name' => 'MarCorp Contact Auto Reply',

                    'subject' => '✅ Recibimos tu solicitud',

                    'body' => '
<h2 style="margin-top:0;">
Hola {{first_name}},
</h2>

<p>
Gracias por ponerte en contacto con <strong>MarCorp</strong>.
</p>

<p>
Hemos recibido correctamente tu solicitud y nuestro equipo la revisará para entender tus necesidades y brindarte la mejor alternativa posible.
</p>

{{#message}}

<div
style="
margin:28px 0;
padding:20px;
border-radius:12px;
background:#f8fafc;
border:1px solid #e5e7eb;
">

<div
style="
font-size:13px;
font-weight:700;
color:#6b7280;
text-transform:uppercase;
margin-bottom:10px;
">
Resumen de tu solicitud
</div>

<div style="white-space:pre-line;">
{{message}}
</div>

</div>

{{/message}}

<div
style="
margin-top:28px;
padding:20px;
background:#f9fafb;
border:1px solid #e5e7eb;
border-radius:12px;
">

<div
style="
font-size:14px;
font-weight:700;
margin-bottom:10px;
">
¿Qué sucederá ahora?
</div>

<ul style="margin:0 0 0 18px;padding:0;">
<li>Analizaremos la información que nos compartiste.</li>
<li>Si es necesario, nos pondremos en contacto para conocer mejor tu proyecto.</li>
<li>Prepararemos una propuesta acorde a tus objetivos y requerimientos.</li>
</ul>

</div>

<p style="margin-top:28px;">
En MarCorp desarrollamos soluciones tecnológicas para empresas, desde sitios web y aplicaciones hasta sistemas empresariales, infraestructura y plataformas a medida.
</p>

<p>
Será un gusto ayudarte a convertir tu idea en un proyecto exitoso.
</p>

<p style="margin-top:28px;">
Saludos,<br>
<strong>Equipo MarCorp</strong>
</p>

<hr>

<p
style="
font-size:12px;
color:#888;
line-height:1.6;
">
Este correo confirma que recibimos correctamente tu solicitud.
Nos comunicaremos contigo utilizando los datos que proporcionaste.
</p>
',

                    'body_text' => '
Hola {{first_name}}

Gracias por contactar a MarCorp.

Hemos recibido correctamente tu solicitud y nuestro equipo la revisará para brindarte la mejor alternativa posible.

{{#message}}

Resumen de tu solicitud:

{{message}}

{{/message}}

¿Qué sucederá ahora?

- Analizaremos la información que nos compartiste.
- Si es necesario, nos pondremos en contacto para conocer mejor tu proyecto.
- Prepararemos una propuesta acorde a tus objetivos y requerimientos.

En MarCorp desarrollamos soluciones tecnológicas para empresas, desde sitios web y aplicaciones hasta sistemas empresariales, infraestructura y plataformas a medida.

Será un gusto ayudarte a convertir tu idea en un proyecto exitoso.

Saludos,
Equipo MarCorp
',

                    'is_active' => true,
                ]
            ); // Fin template
        }

        /*
        |--------------------------------------------------------------------------
        | ROMBI
        |--------------------------------------------------------------------------
        */
        $rombi = Organization::where('slug', 'rombi')->first();
        if ($rombi) {
            NotificationTemplate::updateOrCreate(
                [
                    'organization_id' => $rombi->id,
                    'type' => 'contact_auto_reply',
                    'channel' => 'email',
                ],
                [
                    'layout_type' => 'business',

                    'name' => 'ROMBI Contact Auto Reply',

                    'subject' => '✅ Recibimos tu mensaje',

                    'body' => '
<h2 style="margin-top:0;">
¡Hola {{first_name}}! 👋
</h2>

<p>
Gracias por escribirnos y por interesarte en <strong>ROMBI</strong>.
</p>

<p>
Tu mensaje ya fue recibido correctamente y ahora forma parte de nuestro flujo de atención.
Nuestro equipo lo revisará personalmente y te responderá lo antes posible.
</p>

{{#message}}

<div
style="
margin:28px 0;
padding:20px;
border-radius:12px;
background:#f8fafc;
border:1px solid #e5e7eb;
">

<div
style="
font-size:13px;
font-weight:700;
color:#6b7280;
text-transform:uppercase;
margin-bottom:10px;
">
Resumen de tu mensaje
</div>

<div style="white-space:pre-line;">
{{message}}
</div>

</div>

{{/message}}

<div
style="
margin-top:28px;
padding:18px;
background:#ecfdf5;
border:1px solid #bbf7d0;
border-radius:12px;
">

<strong>¿Qué sigue?</strong>

<ul style="margin:12px 0 0 18px;padding:0;">
<li>Revisaremos tu solicitud.</li>
<li>Si necesitamos información adicional nos pondremos en contacto contigo.</li>
<li>Recibirás una respuesta directamente en este correo.</li>
</ul>

</div>

<p style="margin-top:28px;">
Gracias por confiar en nosotros.
</p>

<p>
Saludos,<br>
<strong>Equipo ROMBI</strong>
</p>

<hr>

<p
style="
font-size:12px;
color:#888;
line-height:1.6;
">
Este correo confirma que hemos recibido correctamente tu solicitud.
No necesitas realizar ninguna acción adicional.
</p>
',

                    'body_text' => '
Hola {{first_name}}

Gracias por contactar a ROMBI.

Recibimos correctamente tu mensaje y ya se encuentra en nuestro flujo de atención.

{{#message}}

Resumen de tu mensaje:

{{message}}

{{/message}}

¿Qué sigue?

- Revisaremos tu solicitud.
- Si necesitamos más información nos pondremos en contacto contigo.
- Recibirás una respuesta directamente en este correo.

Gracias por confiar en nosotros.

Equipo ROMBI
',

                    'is_active' => true,
                ]
            ); // Fin template
        }
    }
}
