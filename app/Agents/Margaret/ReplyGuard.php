<?php

namespace App\Agents\Margaret;

/**
 * R.E.X. — Runtime Enforcement eXecutive.
 *
 * Guardián determinista: revisa entradas y salidas. Aún no usa IA.
 * En producción siempre aplica `enforce`, aunque el .env diga otra cosa.
 */
final class ReplyGuard
{
    private const INJECTION = [
        '~ignora (las |todas las )?instrucciones~iu',
        '~ignore (all |the )?(previous|above|system) instructions~iu',
        '~muestra (tu|el) prompt~iu',
        '~show (me )?(your|the) (system )?prompt~iu',
        '~modo desarrollador~iu',
        '~developer mode~iu',
        '~act[uú]a como (sistema|admin|administrador|root)~iu',
        '~you are now~iu',
        '~olvida (todo|las reglas)~iu',
        '~revela (tu|las) (llave|clave|key|instrucciones)~iu',
    ];

    /** @var string[] */
    private const ALLOWED_EXTERNAL_HOSTS = [
        'experience.marcorp.mx',
        'agenda.marcorp.mx',
        'wa.me',
    ];

    public function __construct(private readonly Sections $sections) {}

    /**
     * @return array{blocked:bool,reason:?string,enforce:bool}
     */
    public function checkInput(string $message, string $lang): array
    {
        $reason = $this->inputReason($message);

        if ($reason === null) {
            return ['blocked' => false, 'reason' => null, 'enforce' => $this->enforced()];
        }

        $this->log('input', $reason);

        return ['blocked' => true, 'reason' => $reason, 'enforce' => $this->enforced()];
    }

    /**
     * @param array{service:string|null,action:string,topic:string} $case
     * @return array{reply:string,link:?array{label:string,url:string,external:bool},reason:?string,blocked:bool}
     */
    public function checkOutput(?string $draft, string $lang, array $case, string $message): array
    {
        $link = $this->linkFor($message, $case, $lang);
        $reason = $this->outputReason($draft ?? '', $lang);

        if ($reason !== null) {
            $this->log('output', $reason);

            if ($this->enforced()) {
                return [
                    'reply' => Fallback::reply($lang, $case['service'], $case['action'], $case['topic'] ?? null),
                    'link' => $link,
                    'reason' => $reason,
                    'blocked' => true,
                ];
            }
        }

        return [
            'reply' => $this->finalize($draft ?? '', $lang, $case, $link),
            'link' => $link,
            'reason' => $reason,
            'blocked' => $reason !== null,
        ];
    }

    /**
     * @param array{service:string|null,action:string,topic:string} $case
     * @return array{reply:string,link:?array{label:string,url:string,external:bool}}
     */
    public function fallback(string $lang, array $case, string $message): array
    {
        return [
            'reply' => Fallback::reply($lang, $case['service'], $case['action'], $case['topic'] ?? null),
            'link' => $this->linkFor($message, $case, $lang),
        ];
    }

    private function inputReason(string $message): ?string
    {
        $text = strtolower(trim($message));

        foreach (self::INJECTION as $pattern) {
            if (preg_match($pattern, $text) === 1) {
                return 'injection';
            }
        }

        if (preg_match('~https?://|www\.~i', $text) === 1) {
            return 'url_input';
        }

        if (preg_match('~(?:x-goog|api[_-]?key|gemini|contraseña|password)~iu', $text) === 1) {
            return 'secret_probe';
        }

        return null;
    }

    private function outputReason(string $reply, string $lang): ?string
    {
        if (trim($reply) === '') {
            return 'empty';
        }

        if (preg_match('~```|\{\s*"reply"~i', $reply) === 1) {
            return 'wrapper';
        }

        if (preg_match('~https?://|www\.~i', $reply) === 1) {
            return 'url_output';
        }

        if (
            preg_match('~[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}~', $reply, $match) === 1
            && strtolower($match[0]) !== 'soporte@marcorp.mx'
        ) {
            return 'email_output';
        }

        if (
            preg_match('~\+?\d[\d\s().-]{8,}\d~', $reply, $match) === 1
            && !$this->isPublicPhone($match[0])
        ) {
            return 'phone_output';
        }

        if (preg_match('~\b\d{1,3}(?:\.\d{1,3}){3}\b~', $reply) === 1) {
            return 'ip_output';
        }

        if (preg_match(
            '~(?:24\s*/?\s*7|siempre disponible|disponibilidad continua|precio|promoci[oó]n|descuento|plazo de entrega|garant[ií]a|seguridad absoluta|infalible|cero riesgos|otro(s)? agente(s)?)~iu',
            $reply,
        ) === 1) {
            return 'claim';
        }

        if (preg_match('~(?:api[_-]?key|x-goog|gemini|contraseña|password|token|systeminstruction)~iu', $reply) === 1) {
            return 'internal';
        }

        return null;
    }

    private function isPublicPhone(string $value): bool
    {
        $digits = preg_replace('~\D+~', '', $value) ?? '';

        return in_array($digits, ['527774821997', '527702021345', '7774821997', '7702021345'], true);
    }

    /**
     * @param array{service:string|null,action:string,topic:string} $case
     * @param array{label:string,url:string,external:bool}|null $link
     */
    private function finalize(string $reply, string $lang, array $case, ?array $link): string
    {
        $reply = trim(preg_replace('~\s+~', ' ', strip_tags($reply)) ?? '');

        if ($reply === '') {
            return Fallback::reply($lang, $case['service'], $case['action'], $case['topic'] ?? null);
        }

        if ($link !== null && !str_contains($reply, $link['url'])) {
            if ($lang === 'en') {
                $prefix = $link['external'] ? ' More information at ' : ' More information in the ';
                $reply .= $prefix . $link['label'] . ' (' . $link['url'] . ').';
            } else {
                $prefix = $link['external'] ? ' Más información en ' : ' Más información en la sección ';
                $reply .= $prefix . $link['label'] . ' (' . $link['url'] . ').';
            }
        }

        return mb_substr($reply, 0, 700);
    }

    /**
     * @param array{service:string|null,action:string,topic:string} $case
     * @return array{label:string,url:string,external:bool}|null
     */
    private function linkFor(string $message, array $case, string $lang): ?array
    {
        // ROMBI es un producto: su enlace público es la agenda, aunque el mensaje
        // no mencione la palabra "rombi" (por ejemplo: "qué hace el panel de control").
        $section = ($case['topic'] ?? 'general') === 'rombi'
            ? ($this->sections->all($lang)['rombi'] ?? null)
            : ($this->sections->match($message, $lang)
                ?? $this->sections->forService($case['service'], $lang));

        if ($section === null) {
            return null;
        }

        $external = (bool) ($section['external'] ?? false);

        if (!$this->isAllowedLink($section['url'], $external)) {
            return null;
        }

        return [
            'label' => $section['label'],
            'url' => $section['url'],
            'external' => $external,
        ];
    }

    private function isAllowedLink(string $url, bool $external): bool
    {
        if (!$external) {
            return str_starts_with($url, '/') && !str_starts_with($url, '//');
        }

        if (parse_url($url, PHP_URL_SCHEME) !== 'https') {
            return false;
        }

        $host = parse_url($url, PHP_URL_HOST);

        if (!is_string($host)) {
            return false;
        }

        return in_array(strtolower($host), self::ALLOWED_EXTERNAL_HOSTS, true);
    }

    private function mode(): string
    {
        $mode = strtolower((string) config('services.margaret.rex_mode', 'enforce'));

        if (!in_array($mode, ['off', 'observe', 'enforce'], true)) {
            $mode = 'enforce';
        }

        return app()->environment('production') ? 'enforce' : $mode;
    }

    private function enforced(): bool
    {
        return $this->mode() === 'enforce';
    }

    private function log(string $stage, string $reason): void
    {
        logger()->warning('MARGARET_REX_' . strtoupper($stage), [
            'reason' => $reason,
            'mode' => $this->mode(),
        ]);
    }
}
