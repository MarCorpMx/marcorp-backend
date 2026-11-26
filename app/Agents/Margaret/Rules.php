<?php

namespace App\Agents\Margaret;

class Rules
{
    private const BOOKING = [
        'cita',
        'calendario',
        'booking',
        'schedule',
        'appointment',
        'reservar',
        'agendar',
    ];

    private const IDENTITY = [
        'que eres',
        'quien eres',
        'que haces',
        'dime que haces',
        'que puedes hacer',
        'que sabes hacer',
        'who are you',
        'what are you',
        'what can you do',
    ];

    private const CONTACT = [
        'contacto',
        'contactar',
        'hablar con una persona',
        'hablar con alguien',
        'persona real',
        'alguien real',
        'humano',
        'llamar',
        'correo',
        'whatsapp',
        'talk to a person',
        'real person',
        'human',
    ];

    /** Producto ROMBI: no es uno de los tres servicios, por eso conserva service=null. */
    private const ROMBI = [
        'rombi',
        'saas',
        'mi agenda',
        'agenda publica',
        'booking publico',
        'pagina de reservas',
        'reservas',
        'reservar en linea',
        'sucursal',
        'sucursales',
        'staff',
        'colaboradores',
        'recordatorios',
        'disponibilidad',
        'catalogo de servicios',
        'autogestion',
        'panel de administracion',
        'panel de control',
        'dashboard',
        'mi organizacion',
        'configuracion de la organizacion',
        'gestion de equipo',
        'directorio de clientes',
        'reportes',
        'metricas',
        'horarios de atencion',
        'dias libres',
        'reservas online',
        'enlace de reservas',
        'roles y permisos',
        'invitaciones',
        'onboarding',
        'suscripcion',
        'agenda de citas',
        'gestion de citas',
        'gestion de reservas',
        'software de citas',
        'qr',
    ];

    private const EXPERIENCE = [
        'conferencia',
        'conferencias',
        'charla',
        'charlas',
        'platica',
        'platicas',
        'seminario',
        'sesion',
        'taller',
        'talleres',
        'capacitacion',
        'entrenamiento',
        'equipo',
        'equipos',
        'talk',
        'workshop',
        'experience',
        'experiencia',
        'demo',
        'demos',
        'demostracion',
        'demostraciones',
        'hacking etico de ia',
        'hacking etico',
        'prompt injection',
        'jailbreaking',
        'phishing',
        'ingenieria social',
        'wifi',
        'redes wifi',
        'ataques web',
        'estudiantes',
        'docentes',
        'universidad',
        'institucion',
        'organizacion',
    ];

    private const SECURITY = [
        'auditor',
        'auditar',
        'auditoria',
        'riesgo',
        'brecha',
        'incidente',
        'monitoreo',
        'seguridad',
        'ciberseguridad',
        'cybersecurity',
        'seguridad informatica',
        'ciber',
        'vulnerabilidad',
        'risk',
        'audit',
        'breach',
        'hardening',
        'firewall',
        'seguro',
        'servidor seguro',
        'accesos',
        'exposicion',
    ];

    private const AI = [
        'ia',
        'ai',
        'agente',
        'agent',
        'agente de ia',
        'inteligencia artificial',
        'automatizar',
        'automatizacion',
        'permisos',
        'logs',
        'modelo',
        'chatbot',
        'chat bot',
        'bot',
        'bots',
        'llm',
    ];

    private const CLOUD = [
        'codigo',
        'code',
        'commit',
        'deploy',
        'despliegue',
        'pipeline',
        'cicd',
        'dependencia',
        'artefacto',
        'devsecops',
        'build',
        'gate',
        'repositorio',
    ];

    private const APP = [
        'app',
        'apps',
        'aplicacion',
        'aplicaciones',
        'aplicativo',
        'software',
        'sotware',
        'sofware',
        'sistema',
        'plataforma',
        'desarrollo',
        'desarrollar',
        'programar',
        'sitio web',
        'pagina web',
        'app web',
        'application',
    ];

    /**
     * @return array{service:string|null,action:string,topic:string}
     */
    public function classify(string $message): array
    {
        $text = $this->normalize($message);

        if ($this->matches($text, self::BOOKING)) {
            return ['service' => null, 'action' => 'booking', 'topic' => 'general'];
        }

        if ($this->matches($text, self::IDENTITY)) {
            return ['service' => null, 'action' => 'none', 'topic' => 'identity'];
        }

        if ($this->matches($text, self::CONTACT)) {
            return ['service' => null, 'action' => 'contact', 'topic' => 'contact'];
        }

        if ($this->matches($text, self::ROMBI)) {
            return ['service' => null, 'action' => 'contact', 'topic' => 'rombi'];
        }

        if ($this->matches($text, self::EXPERIENCE)) {
            return ['service' => 'experience', 'action' => 'contact', 'topic' => 'general'];
        }

        if ($this->matches($text, self::SECURITY)) {
            return ['service' => 'security', 'action' => 'contact', 'topic' => 'general'];
        }

        if ($this->matches($text, self::AI)) {
            return ['service' => 'ai', 'action' => 'contact', 'topic' => 'general'];
        }

        if ($this->matches($text, self::CLOUD)) {
            return ['service' => 'cloud', 'action' => 'contact', 'topic' => 'general'];
        }

        if ($this->matches($text, self::APP)) {
            return ['service' => null, 'action' => 'contact', 'topic' => 'app'];
        }

        return ['service' => null, 'action' => 'none', 'topic' => 'general'];
    }

    /**
     * Etiqueta agregada para métricas: nunca incluye el mensaje del visitante.
     *
     * @param array{service:string|null,action:string,topic:string} $case
     */
    public function bucket(array $case): string
    {
        $topic = $case['topic'] ?? 'general';

        if ($topic !== 'general') {
            return $topic;
        }

        return $case['service'] ?? 'unknown';
    }

    private function normalize(string $message): string
    {
        $text = strtolower($message);

        return str_replace(
            ['á', 'é', 'í', 'ó', 'ú', 'ñ', 'ü'],
            ['a', 'e', 'i', 'o', 'u', 'n', 'u'],
            $text
        );
    }

    /**
     * @param string[] $keys
     */
    private function matches(string $text, array $keys): bool
    {
        foreach ($keys as $key) {
            $pattern = '/\b' . preg_quote($key, '/') . '\b/u';

            if (preg_match($pattern, $text) === 1) {
                return true;
            }
        }

        return false;
    }
}
