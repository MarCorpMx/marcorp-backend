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
        'ciber',
        'vulnerabilidad',
        'risk',
        'audit',
        'breach',
        'hardening',
    ];

    private const AI = [
        'ia',
        'ai',
        'agente',
        'agent',
        'inteligencia artificial',
        'automatizar',
        'permisos',
        'logs',
        'modelo',
    ];

    private const CLOUD = [
        'codigo',
        'code',
        'commit',
        'deploy',
        'pipeline',
        'cicd',
        'dependencia',
        'artefacto',
        'devsecops',
        'build',
        'gate',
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

        return ['service' => null, 'action' => 'none', 'topic' => 'general'];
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
