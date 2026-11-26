<?php

namespace App\Agents\Margaret;

class Fallback
{
    /**
     * Respuesta determinista: no consume tokens y conserva el caso.
     */
    public static function reply(
        string $lang,
        ?string $service = null,
        string $action = 'none',
        ?string $topic = null,
    ): string {
        if ($topic === 'identity') {
            return $lang === 'en'
                ? 'I am MARGARET, MarCorp\'s public front door. I can guide you on hardened AI, DevSecOps and cybersecurity.'
                : 'Soy MARGARET, la puerta pública de MarCorp. Puedo orientarte sobre IA blindada, DevSecOps y ciberseguridad.';
        }

        if ($topic === 'contact') {
            return $lang === 'en'
                ? 'You can talk directly with MarCorp. Tell me briefly what you need and I will point you to the right contact.'
                : 'Puedes hablar directamente con MarCorp. Cuéntame brevemente qué necesitas y te indico el canal indicado.';
        }

        if ($topic === 'app') {
            return $lang === 'en'
                ? 'We can review your app or software idea and add security and delivery controls from the start.'
                : 'Podemos revisar tu app o idea de software y añadir controles de seguridad y entrega desde el inicio.';
        }

        if ($topic === 'rombi' && $action !== 'booking') {
            return $lang === 'en'
                ? 'ROMBI is our platform for managing services, branches, availability and appointments, with a public booking page for customers.'
                : 'ROMBI es nuestra plataforma para gestionar servicios, sucursales, disponibilidad y citas, con una agenda pública para tus clientes.';
        }

        $replies = $lang === 'en'
            ? [
                'cloud' => 'I can help you review your delivery pipeline and add clear checks before deployment.',
                'security' => 'I can help you review what is exposed and close what should not be open.',
                'ai' => 'Tell me what you want to automate or whether you need a chatbot for your site, and I will point you to a sensible first step.',
                'experience' => 'I can tell you about our conferences and live technology demos for teams, schools and organizations.',
                'booking' => 'You can book directly in MarCorp\'s public booking.',
            ]
            : [
                'cloud' => 'Puedo ayudarte a revisar tu pipeline y dejar controles claros antes de desplegar.',
                'security' => 'Puedo ayudarte a revisar qué está expuesto y cerrar lo que no debe estar abierto.',
                'ai' => 'Cuéntame qué quieres automatizar o si buscas un chatbot para tu web y te indico por dónde empezar.',
                'experience' => 'Puedo contarte sobre nuestras conferencias y demostraciones tecnológicas en vivo para equipos, escuelas y organizaciones.',
                'booking' => 'Puedes agendar directamente en el booking público de MarCorp.',
            ];

        if ($action === 'booking') {
            return $replies['booking'];
        }

        if ($service !== null && isset($replies[$service])) {
            return $replies[$service];
        }

        return $lang === 'en'
            ? 'Tell me briefly what you need and I will point you to the right next step.'
            : 'Cuéntame brevemente qué necesitas y te indico el siguiente paso.';
    }
}
