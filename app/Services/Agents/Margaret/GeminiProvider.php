<?php

namespace App\Services\Agents\Margaret;

use App\Agents\Margaret\Prompts;
use App\Contracts\AgentProvider;
use Illuminate\Support\Facades\Http;

class GeminiProvider implements AgentProvider
{
    public function ask(
        string $message,
        string $lang,
        ?string $service,
        string $sessionId
    ): ?string {
        $key = (string) config('services.margaret.key');

        if ($key === '') {
            return null;
        }

        $model = (string) config('services.margaret.model', 'gemini-2.5-flash');

        $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/'
            . rawurlencode($model)
            . ':generateContent';

        $response = Http::withHeaders([
            'x-goog-api-key' => $key,
        ])
            ->timeout((int) config('services.margaret.timeout', 8))
            ->retry((int) config('services.margaret.retries', 1), 150)
            ->post($endpoint, [
                'systemInstruction' => [
                    'parts' => [[
                        'text' => Prompts::system($lang, $service),
                    ]],
                ],
                'contents' => [[
                    'role' => 'user',
                    'parts' => [[
                        'text' => $message,
                    ]],
                ]],
                'generationConfig' => [
                    'temperature' => 0.3,
                    'maxOutputTokens' => 512,
                ],
            ]);

        if (!$response->successful()) {
            logger()->warning('MARGARET_PROVIDER_HTTP', [
                'status' => $response->status(),
                'driver' => 'gemini',
            ]);

            return null;
        }

        return $this->extractReply($response->json() ?? []);
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function extractReply(array $payload): ?string
    {
        $text = $payload['candidates'][0]['content']['parts'][0]['text'] ?? null;

        if (!is_string($text)) {
            return null;
        }

        $text = trim($text);

        if ($text === '') {
            return null;
        }

        $clean = preg_replace('/^```(?:json)?\s*/i', '', $text);
        $clean = preg_replace('/\s*```$/', '', (string) $clean);
        $clean = trim((string) $clean);

        // Intento 1: JSON completo y válido.
        $json = json_decode($clean, true);

        if (
            is_array($json)
            && isset($json['reply'])
            && is_string($json['reply'])
            && trim($json['reply']) !== ''
        ) {
            $reply = trim($json['reply']);

            return $this->isTruncated($reply) ? null : mb_substr($reply, 0, 600);
        }

        // Intento 2: comillas internas sin escapar rompieron el JSON.
        // Tomamos el valor de "reply" hasta el último cierre antes de } o final.
        if (preg_match('/"\s*reply\s*"\s*:\s*"(.*)"\s*\}?\s*$/s', $clean, $m) === 1) {
            $reply = trim(stripcslashes($m[1]));

            if ($reply === '') {
                return null;
            }

            // Si se colaron otras claves, mejor fallback que un valor mezclado.
            if (preg_match('/",\s*"[A-Za-z_][A-Za-z0-9_]*"\s*:/', $reply) === 1) {
                return null;
            }

            return $this->isTruncated($reply) ? null : mb_substr($reply, 0, 600);
        }

        // Intento 3: texto plano, nunca devolver el wrapper del JSON roto.
        if (str_starts_with($clean, '{') || str_starts_with($clean, '[') || str_starts_with($clean, '`')) {
            return null;
        }

        $plain = mb_substr($clean, 0, 600);

        return $this->isTruncated($plain) ? null : $plain;
    }

    /**
     * Un borrador que termina en artículo o preposición está cortado.
     * Devuelve null para que el backend use su fallback determinista.
     */
    private function isTruncated(string $reply): bool
    {
        $text = rtrim($reply, " \t\n\r\0\x0B\"'.,;:!?¿¡)");

        if ($text === '' || preg_match('/[.!?]$/u', $text) === 1) {
            return false;
        }

        if (preg_match('/\p{L}+$/u', $text, $m) !== 1) {
            return false;
        }

        $last = mb_strtolower($m[0], 'UTF-8');

        return in_array($last, [
            'a', 'al', 'de', 'del', 'la', 'el', 'los', 'las', 'un', 'una', 'unos', 'unas',
            'en', 'y', 'o', 'para', 'por', 'con', 'sin', 'sobre',
            'the', 'of', 'to', 'and', 'for', 'with', 'an',
        ], true);
    }
}
