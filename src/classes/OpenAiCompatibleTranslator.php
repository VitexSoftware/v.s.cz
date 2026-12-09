<?php

declare(strict_types=1);

/**
 * This file is part of the VitexSoftware package
 *
 * https://vitexsoftware.com/
 *
 * (c) Vítězslav Dvořák <http://vitexsoftware.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace VSCZ;

/**
 * Translator talking to any OpenAI-compatible chat API
 * (llama.cpp server, Ollama /v1, vLLM, ...).
 */
final class OpenAiCompatibleTranslator implements Translator
{
    private const LANGUAGES = ['cs' => 'Czech', 'en' => 'English', 'sk' => 'Slovak', 'de' => 'German'];

    /** @var callable(string, array<string>, string, int): array{0: int, 1: string} */
    private $http;

    /**
     * @param string        $baseUrl API base including version, e.g. http://10.11.182.105:8080/v1
     * @param null|callable $http    transport (url, headers, payload, timeout) => [status, body]; curl by default
     */
    public function __construct(
        private string $baseUrl,
        private string $model = '',
        private string $apiKey = '',
        private int $timeout = 120,
        ?callable $http = null,
    ) {
        $this->http = $http ?? [self::class, 'curlPost'];
    }

    public function translate(string $text, string $targetLang, string $kind): ?string
    {
        if (trim($text) === '') {
            return null;
        }

        $language = self::LANGUAGES[$targetLang] ?? $targetLang;
        $system = $kind === self::KIND_TITLE
            ? "Translate the following GitHub release title to {$language}. Keep version numbers, project names, and technical identifiers unchanged. Return only the translated title, nothing else."
            : "Translate the following GitHub release notes from English to {$language}. Keep ALL Markdown and HTML formatting, code blocks, commands, URLs, package names, and technical identifiers exactly as-is. Only translate prose text. Return only the translated text.";

        $request = [
            'messages' => [
                ['role' => 'system', 'content' => $system],
                ['role' => 'user', 'content' => $text],
            ],
            'temperature' => 0.2,
            'stream' => false,
        ];

        if ($this->model !== '') {
            $request['model'] = $this->model;
        }

        $headers = ['Content-Type: application/json'];

        if ($this->apiKey !== '') {
            $headers[] = 'Authorization: Bearer '.$this->apiKey;
        }

        try {
            [$status, $raw] = ($this->http)(
                rtrim($this->baseUrl, '/').'/chat/completions',
                $headers,
                json_encode($request, \JSON_UNESCAPED_UNICODE | \JSON_THROW_ON_ERROR),
                $this->timeout,
            );
        } catch (\Throwable $exc) {
            error_log('Translation request failed: '.$exc->getMessage());

            return null;
        }

        if ($status !== 200) {
            error_log('Translation backend answered HTTP '.$status);

            return null;
        }

        $response = json_decode($raw, true);
        $choice = \is_array($response) ? ($response['choices'][0] ?? null) : null;

        // A cut-off translation is worse than the untranslated original.
        if (!\is_array($choice) || ($choice['finish_reason'] ?? 'stop') === 'length') {
            return null;
        }

        $content = $choice['message']['content'] ?? null;

        if (!\is_string($content)) {
            return null;
        }

        // Reasoning models may prepend their thoughts.
        $content = trim((string) preg_replace('#<think>.*?</think>#s', '', $content));

        return $content === '' ? null : $content;
    }

    /**
     * @param array<string> $headers
     *
     * @return array{0: int, 1: string}
     */
    public static function curlPost(string $url, array $headers, string $payload, int $timeout): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            \CURLOPT_RETURNTRANSFER => true,
            \CURLOPT_HTTPHEADER => $headers,
            \CURLOPT_POSTFIELDS => $payload,
            \CURLOPT_CONNECTTIMEOUT => 5,
            \CURLOPT_TIMEOUT => $timeout,
        ]);
        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, \CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [$status, \is_string($raw) ? $raw : ''];
    }
}
