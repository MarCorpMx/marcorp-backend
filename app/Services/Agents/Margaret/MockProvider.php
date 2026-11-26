<?php

namespace App\Services\Agents\Margaret;

use App\Contracts\AgentProvider;

class MockProvider implements AgentProvider
{
    public function ask(
        string $message,
        string $lang,
        ?string $service,
        string $sessionId
    ): ?string {
        $replies = [
            'cloud' => $lang === 'en'
                ? 'I can help you review your delivery pipeline and add clear checks before deployment.'
                : 'Puedo ayudarte a revisar tu pipeline y dejar controles claros antes de desplegar.',
            'security' => $lang === 'en'
                ? 'I can help you review what is exposed and close what should not be open.'
                : 'Puedo ayudarte a revisar qué está expuesto y cerrar lo que no debe estar abierto.',
            'ai' => $lang === 'en'
                ? 'Tell me what you want to automate and I will point you to a sensible first step.'
                : 'Cuéntame qué quieres automatizar y te indico por dónde empezar.',
            'experience' => $lang === 'en'
                ? 'I can help you shape a session for your team.'
                : 'Puedo ayudarte a dar forma a una sesión para tu equipo.',
            'booking' => $lang === 'en'
                ? 'I can help you set up a conversation at the agreed time.'
                : 'Puedo ayudarte a agendar una conversación en el momento acordado.',
        ];

        if ($service !== null && isset($replies[$service])) {
            return $replies[$service];
        }

        return $lang === 'en'
            ? 'Tell me briefly what you need and I will point you to the right next step.'
            : 'Cuéntame brevemente qué necesitas y te indico el siguiente paso.';
    }
}
