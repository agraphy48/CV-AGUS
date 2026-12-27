<?php

namespace App\Services\Ai;

use App\Models\AiProviderProfile;
use App\Support\UrlGuard;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

/**
 * Thin wrapper around any OpenAI-compatible chat-completions endpoint (OpenAI, DeepSeek, or a
 * custom base_url). This is the only vendor integration this feature ships with - Anthropic/Gemini
 * are not implemented since they don't share this request/response shape and would need bespoke
 * clients; can be added later behind the same interface if needed.
 */
class OpenAiCompatibleClient
{
    public function __construct(protected AiProviderProfile $profile)
    {
    }

    /**
     * Send a chat-completion request and parse the assistant's reply as JSON.
     *
     * @return array{ok: bool, data?: array, error?: string, raw?: string, usage?: array}
     */
    public function chatJson(string $systemPrompt, string $userPrompt, float $temperature = 0.7, int $maxTokens = 4000): array
    {
        $url = $this->profile->resolvedBaseUrl() . '/chat/completions';

        try {
            UrlGuard::assertPublicHttpUrl($url);
            $response = Http::withToken($this->profile->api_key)
                ->timeout(75)
                ->connectTimeout(10)
                ->withoutRedirecting()
                ->retry(1, 500, throw: false)
                ->post($url, [
                    'model' => $this->profile->model,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt],
                    ],
                    'temperature' => $temperature,
                    'max_tokens' => $maxTokens,
                    'response_format' => ['type' => 'json_object'],
                ]);
        } catch (Throwable $e) {
            // Network failure, DNS error, timeout, etc. Never let this bubble up and kill the
            // scheduled command or the manual-trigger request.
            return ['ok' => false, 'error' => 'Koneksi ke provider AI gagal: ' . $e->getMessage()];
        }

        if ($response->failed()) {
            $body = Str::limit((string) $response->body(), 500);

            return ['ok' => false, 'error' => "Provider AI mengembalikan HTTP {$response->status()}: {$body}"];
        }

        $json = $response->json();
        $content = $json['choices'][0]['message']['content'] ?? null;

        if (! $content) {
            return ['ok' => false, 'error' => 'Respons AI kosong atau tidak sesuai format yang diharapkan.'];
        }

        $decoded = $this->decodeJson($content);

        if (! is_array($decoded)) {
            return ['ok' => false, 'error' => 'Gagal mem-parsing JSON dari respons AI.', 'raw' => Str::limit($content, 1000)];
        }

        return ['ok' => true, 'data' => $decoded, 'usage' => $json['usage'] ?? null];
    }

    /**
     * Decode a JSON payload from the model's reply, tolerating markdown code fences or stray text
     * around the JSON object (some models ignore response_format instructions).
     */
    protected function decodeJson(string $content): ?array
    {
        $decoded = json_decode($content, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        // Strip ```json ... ``` fences if present.
        if (preg_match('/```(?:json)?\s*(\{.*\})\s*```/is', $content, $m)) {
            $decoded = json_decode($m[1], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        // Fall back to the first {...} block found in the text.
        if (preg_match('/\{.*\}/s', $content, $m)) {
            $decoded = json_decode($m[0], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }
}
