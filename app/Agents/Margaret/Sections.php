<?php

namespace App\Agents\Margaret;

/**
 * Catálogo determinista de secciones públicas y datos públicos.
 *
 * El modelo puede nombrar secciones, pero nunca escribe URLs.
 * Este catálogo es la única fuente de rutas permitidas.
 */
final class Sections
{
    /** @var array<string, array{es:string,en:string}> */
    private const PUBLIC_INFO = [
        'name' => ['es' => 'MarCorp', 'en' => 'MarCorp'],
        'origin' => ['es' => 'Jiutepec, Morelos, México', 'en' => 'Jiutepec, Morelos, Mexico'],
        'email' => ['es' => 'soporte@marcorp.mx', 'en' => 'soporte@marcorp.mx'],
        'phone' => ['es' => '+52 777 482 1997', 'en' => '+52 777 482 1997'],
        'whatsapp' => ['es' => '+52 770 202 1345', 'en' => '+52 770 202 1345'],
        'slogan' => ['es' => 'SOLUCIONES EN TECNOLOGÍA', 'en' => 'TECHNOLOGY SOLUTIONS'],
    ];

    /**
     * @return array<string, array{label:string,url:string,summary:string,aliases:string[],external:bool}>
     */
    public function all(string $lang): array
    {
        $urls = [
            'home' => '/',
            'services' => '/servicios',
            'about' => '/nosotros',
            'contact' => '/contacto',
            'privacy' => '/aviso-de-privacidad',
            'security_notice' => '/aviso-de-privacidad-avisos-de-seguridad',
            'terms' => '/terminos-y-condiciones',
            'experience' => 'https://experience.marcorp.mx/',
            'experience_demos' => 'https://experience.marcorp.mx/demos',
            'rombi' => 'https://agenda.marcorp.mx/',
        ];

        $external = [
            'home' => false,
            'services' => false,
            'about' => false,
            'contact' => false,
            'privacy' => false,
            'security_notice' => false,
            'terms' => false,
            'experience' => true,
            'experience_demos' => true,
            'rombi' => true,
        ];

        $labels = [
            'home' => ['es' => 'Inicio', 'en' => 'Home'],
            'services' => ['es' => 'Servicios', 'en' => 'Services'],
            'about' => ['es' => 'Nosotros', 'en' => 'About'],
            'contact' => ['es' => 'Contacto', 'en' => 'Contact'],
            'privacy' => ['es' => 'Aviso de privacidad', 'en' => 'Privacy notice'],
            'security_notice' => ['es' => 'Avisos de seguridad', 'en' => 'Security notices'],
            'terms' => ['es' => 'Términos y condiciones', 'en' => 'Terms and conditions'],
            'experience' => ['es' => 'MarCorp Experience', 'en' => 'MarCorp Experience'],
            'experience_demos' => [
                'es' => 'Experiencias tecnológicas',
                'en' => 'Technology experiences',
            ],
            'rombi' => ['es' => 'ROMBI', 'en' => 'ROMBI'],
        ];

        $summaries = [
            'home' => [
                'es' => 'Panorama general de IA blindada, DevSecOps y ciberseguridad.',
                'en' => 'Overview of hardened AI, DevSecOps and cybersecurity.',
            ],
            'services' => [
                'es' => 'Los tres servicios: DevSecOps, Ciberseguridad e IA Blindada.',
                'en' => 'The three services: DevSecOps, Cybersecurity and Hardened AI.',
            ],
            'about' => [
                'es' => 'Quiénes somos, atención directa y responsable visible.',
                'en' => 'Who we are, direct attention and a visible owner.',
            ],
            'contact' => [
                'es' => 'Canales públicos de contacto y formulario directo.',
                'en' => 'Public contact channels and direct form.',
            ],
            'privacy' => [
                'es' => 'Cómo tratamos los datos personales del visitante.',
                'en' => 'How we handle visitor personal data.',
            ],
            'security_notice' => [
                'es' => 'Aviso de seguridad para contactos obtenidos de fuentes públicas.',
                'en' => 'Security notice for contacts obtained from public sources.',
            ],
            'terms' => [
                'es' => 'Condiciones de uso del sitio y de los servicios.',
                'en' => 'Terms of use of the site and services.',
            ],
            'experience' => [
                'es' => 'Conferencias y demostraciones en vivo de IA y ciberseguridad.',
                'en' => 'Conferences and live AI and cybersecurity demos.',
            ],
            'experience_demos' => [
                'es' => 'Cuatro experiencias tecnológicas prácticas y educativas.',
                'en' => 'Four hands-on educational technology experiences.',
            ],
            'rombi' => [
                'es' => 'Plataforma propia para reservas en línea y gestión de citas.',
                'en' => 'Our own platform for online bookings and appointment management.',
            ],
        ];

        $aliases = [
            'home' => ['inicio', 'home', 'portada', 'pagina principal', 'homepage'],
            'services' => [
                'servicios', 'services', 'devsecops', 'ciberseguridad', 'cybersecurity',
                'ia blindada', 'hardened ai', 'que hacen', 'que ofrecen', 'soluciones',
            ],
            'about' => ['nosotros', 'about', 'quienes son', 'sobre marcorp', 'empresa'],
            'contact' => [
                'contacto', 'contact', 'hablar', 'escribir', 'llamar', 'telefono',
                'correo', 'email', 'whatsapp', 'donde los contacto',
            ],
            'privacy' => [
                'aviso de privacidad', 'privacidad', 'privacy', 'datos personales',
                'arco', 'datos',
            ],
            'security_notice' => [
                'avisos de seguridad', 'seguridad de contactos', 'seguridad publica',
                'security notices', 'fuentes publicas',
            ],
            'terms' => [
                'terminos', 'terminos y condiciones', 'condiciones', 'terms', 'legal',
            ],
            'experience' => [
                'conferencia', 'conferencias', 'charla', 'charlas', 'platica', 'platicas',
                'seminario', 'taller', 'talleres', 'workshop', 'capacitacion',
                'entrenamiento', 'experience', 'experiencia', 'experiencia tecnologica',
                'hacking etico de ia', 'prompt injection', 'jailbreaking', 'phishing',
                'ingenieria social', 'auditoria wifi', 'redes wifi', 'ataques web',
                'estudiantes', 'docentes', 'universidad', 'institucion', 'organizacion',
            ],
            'experience_demos' => [
                'demo', 'demos', 'demostracion', 'demostraciones', 'experiencias',
                'en vivo', 'laboratorio', 'technology lab', 'experimentar',
            ],
            'rombi' => [
                'rombi', 'saas', 'mi agenda', 'agenda publica', 'booking publico',
                'pagina de reservas', 'reservas', 'reservar en linea', 'sucursal',
                'sucursales', 'staff', 'colaboradores', 'recordatorios',
                'disponibilidad', 'catalogo de servicios', 'autogestion',
                'panel de administracion', 'panel de control', 'dashboard',
                'mi organizacion', 'gestion de equipo', 'directorio de clientes',
                'reportes', 'metricas', 'horarios de atencion', 'dias libres',
                'reservas online', 'enlace de reservas', 'roles y permisos',
                'invitaciones', 'onboarding', 'suscripcion', 'agenda de citas',
                'gestion de citas', 'gestion de reservas', 'software de citas', 'qr',
            ],
        ];

        $sections = [];

        foreach ($urls as $key => $url) {
            $sections[$key] = [
                'label' => $labels[$key][$lang] ?? $labels[$key]['es'],
                'url' => $url,
                'summary' => $summaries[$key][$lang] ?? $summaries[$key]['es'],
                'aliases' => $aliases[$key],
                'external' => $external[$key] ?? false,
            ];
        }

        return $sections;
    }

    public function publicInfo(string $lang, string $key): ?string
    {
        if (!isset(self::PUBLIC_INFO[$key])) {
            return null;
        }

        return self::PUBLIC_INFO[$key][$lang] ?? self::PUBLIC_INFO[$key]['es'];
    }

    /**
     * @return array{label:string,url:string,summary:string,aliases:string[],external:bool}|null
     */
    public function match(string $message, string $lang): ?array
    {
        $text = $this->normalize($message);
        $best = null;
        $score = 0;

        foreach ($this->all($lang) as $section) {
            $hits = 0;

            foreach ($section['aliases'] as $alias) {
                $needle = $this->normalize($alias);

                if ($needle !== '' && str_contains($text, $needle)) {
                    $hits++;
                }
            }

            if ($hits > $score) {
                $score = $hits;
                $best = $section;
            }
        }

        return $best;
    }

    /**
     * @return array{label:string,url:string,summary:string,aliases:string[],external:bool}|null
     */
    public function forService(?string $service, string $lang): ?array
    {
        $sections = $this->all($lang);

        $map = [
            'cloud' => 'services',
            'security' => 'services',
            'ai' => 'services',
            'experience' => 'experience',
        ];

        $key = $service === null ? 'contact' : ($map[$service] ?? 'services');

        return $sections[$key] ?? null;
    }

    private function normalize(string $value): string
    {
        $value = strtolower(trim($value));

        return str_replace(
            ['á', 'é', 'í', 'ó', 'ú', 'ñ', 'ü'],
            ['a', 'e', 'i', 'o', 'u', 'n', 'u'],
            $value,
        );
    }
}
