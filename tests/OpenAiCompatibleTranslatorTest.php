<?php

declare(strict_types=1);

namespace VSCZ\Tests;

use PHPUnit\Framework\TestCase;
use VSCZ\NullTranslator;
use VSCZ\OpenAiCompatibleTranslator;
use VSCZ\Translator;
use VSCZ\TranslatorFactory;

final class OpenAiCompatibleTranslatorTest extends TestCase
{
    public function testParsesResponseAndSendsExpectedRequest(): void
    {
        $seen = [];
        $http = static function (string $url, array $headers, string $payload, int $timeout) use (&$seen): array {
            $seen = compact('url', 'headers', 'payload', 'timeout');

            return [200, (string) json_encode(['choices' => [['message' => ['content' => "<think>hmm</think>\nAhoj světe"], 'finish_reason' => 'stop']]])];
        };

        $translator = new OpenAiCompatibleTranslator('http://llm.local:8080/v1/', 'qwen', 'secret', 30, $http);

        self::assertSame('Ahoj světe', $translator->translate('Hello world', 'cs', Translator::KIND_BODY));
        self::assertSame('http://llm.local:8080/v1/chat/completions', $seen['url']);
        self::assertContains('Authorization: Bearer secret', $seen['headers']);
        self::assertSame(30, $seen['timeout']);

        $payload = json_decode($seen['payload'], true);
        self::assertSame('qwen', $payload['model']);
        self::assertStringContainsString('Czech', $payload['messages'][0]['content']);
        self::assertSame('Hello world', $payload['messages'][1]['content']);
    }

    public function testReturnsNullOnFailures(): void
    {
        $cases = [
            'http error' => static fn (): array => [500, ''],
            'garbage' => static fn (): array => [200, 'not json'],
            'truncated' => static fn (): array => [200, (string) json_encode(['choices' => [['message' => ['content' => 'x'], 'finish_reason' => 'length']]])],
            'exception' => static function (): array {
                throw new \RuntimeException('down');
            },
        ];

        foreach ($cases as $name => $http) {
            $translator = new OpenAiCompatibleTranslator('http://x/v1', '', '', 5, $http);
            self::assertNull($translator->translate('Hello', 'cs', Translator::KIND_TITLE), $name);
        }
    }

    public function testFactoryUsesNullTranslatorWithoutUrl(): void
    {
        self::assertInstanceOf(NullTranslator::class, TranslatorFactory::create(static fn (): string => ''));
        self::assertInstanceOf(
            OpenAiCompatibleTranslator::class,
            TranslatorFactory::create(static fn (string $k): string => $k === 'TRANSLATE_LLM_URL' ? 'http://x/v1' : ''),
        );
    }
}
