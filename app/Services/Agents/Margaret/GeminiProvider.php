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
                    'thinkingConfig' => [
                        'thinkingBudget' => 0,
                    ],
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
            return mb_substr(trim($json['reply']), 0, 600);
        }

        // Intento 2: el JSON quedó inválido por comillas internas o barras invertidas.
        // Recuperamos todo el contenido de "reply" hasta el cierre real del objeto.
        if (preg_match('/\"\s*reply\s*\"\s*:\s*\"(.*)\"\s*\}?\s*$/s', $clean, $m) === 1) {
            $reply = trim(stripcslashes($m[1]));

            if (
                $reply !== ''
                && preg_match('/\",\s*\"[A-Za-z_][A-Za-z0-9_]*\"\s*:/', $reply) !== 1
            ) {
                return mb_substr($reply, 0, 600);
            }
        }

        // Intento 3: texto plano, nunca devolver el wrapper del JSON roto.
        if (str_starts_with($clean, '{') || str_starts_with($clean, '[')) {
            return null;
        }

        return mb_substr($clean, 0, 600);
    }
}
