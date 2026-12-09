<?php

declare(strict_types=1);

namespace VSCZ\Tests;

use PHPUnit\Framework\TestCase;
use VSCZ\ArticleImportEndpoint;
use VSCZ\ArticleImporter;
use VSCZ\FileRateLimiter;
use VSCZ\Tests\Support\FakeTranslator;
use VSCZ\Tests\Support\InMemoryNewsStore;

final class ArticleImportEndpointTest extends TestCase
{
    private const TOKEN = 'test-token-0123456789';
    private const URL = 'https://github.com/VitexSoftware/v.s.cz/releases/tag/v1.2.3';

    private InMemoryNewsStore $store;

    protected function setUp(): void
    {
        $this->store = new InMemoryNewsStore();
    }

    public function testOnlyPostIsAllowed(): void
    {
        [$status] = $this->endpoint()->handle('GET', $this->auth(), '', '127.0.0.1');

        self::assertSame(405, $status);
    }

    public function testMissingOrWrongTokenIsForbidden(): void
    {
        $endpoint = $this->endpoint();

        self::assertSame(403, $endpoint->handle('POST', [], $this->body(), '127.0.0.1')[0]);
        self::assertSame(403, $endpoint->handle('POST', ['authorization' => 'Bearer wrong'], $this->body(), '127.0.0.1')[0]);
        self::assertSame(403, $endpoint->handle('POST', ['authorization' => self::TOKEN], $this->body(), '127.0.0.1')[0], 'Bearer scheme required');
        self::assertSame([], $this->store->rows);
    }

    public function testEmptyConfiguredTokenDisablesEndpoint(): void
    {
        $endpoint = $this->endpoint('');

        self::assertSame(403, $endpoint->handle('POST', ['authorization' => 'Bearer '], $this->body(), '127.0.0.1')[0]);
        self::assertSame(403, $endpoint->handle('POST', [], $this->body(), '127.0.0.1')[0]);
    }

    public function testOversizedBodyIsRejected(): void
    {
        $endpoint = $this->endpoint(self::TOKEN, null, 100);

        self::assertSame(413, $endpoint->handle('POST', $this->auth(), str_repeat('x', 101), '127.0.0.1')[0]);
    }

    public function testInvalidJsonIsBadRequest(): void
    {
        $endpoint = $this->endpoint();

        self::assertSame(400, $endpoint->handle('POST', $this->auth(), '{nope', '127.0.0.1')[0]);
        self::assertSame(400, $endpoint->handle('POST', $this->auth(), '[1,2]', '127.0.0.1')[0]);
    }

    public function testDisallowedRepositoryIsUnprocessable(): void
    {
        $body = json_encode(['title' => 't', 'source_url' => 'https://github.com/evil/x/releases/tag/v1']);

        [$status, $doc] = $this->endpoint()->handle('POST', $this->auth(), (string) $body, '127.0.0.1');

        self::assertSame(422, $status);
        self::assertArrayHasKey('error', $doc);
    }

    public function testMissingTitleIsUnprocessable(): void
    {
        $body = json_encode(['source_url' => self::URL]);

        self::assertSame(422, $this->endpoint()->handle('POST', $this->auth(), (string) $body, '127.0.0.1')[0]);
    }

    public function testInsertThenSkip(): void
    {
        $endpoint = $this->endpoint();

        [$status, $doc] = $endpoint->handle('POST', $this->auth(), $this->body(), '127.0.0.1');
        self::assertSame(200, $status);
        self::assertSame('inserted', $doc['status']);
        self::assertGreaterThan(0, $doc['id']);

        [$status2, $doc2] = $endpoint->handle('POST', $this->auth(), $this->body(), '127.0.0.1');
        self::assertSame(200, $status2);
        self::assertSame('skipped', $doc2['status']);
        self::assertSame($doc['id'], $doc2['id']);
    }

    public function testRateLimit(): void
    {
        $dir = sys_get_temp_dir().'/vscz-rl-'.bin2hex(random_bytes(4));
        $endpoint = $this->endpoint(self::TOKEN, new FileRateLimiter($dir, 3, 3600));

        foreach ([1, 2, 3] as $_) {
            self::assertSame(403, $endpoint->handle('POST', [], $this->body(), '10.0.0.1')[0]);
        }

        self::assertSame(429, $endpoint->handle('POST', $this->auth(), $this->body(), '10.0.0.1')[0], 'failed attempts count');
        self::assertSame(200, $endpoint->handle('POST', $this->auth(), $this->body(), '10.0.0.2')[0], 'other IP unaffected');

        array_map('unlink', glob($dir.'/*') ?: []);
        @rmdir($dir);
    }

    private function endpoint(string $token = self::TOKEN, ?FileRateLimiter $limiter = null, int $maxBody = ArticleImportEndpoint::MAX_BODY_BYTES): ArticleImportEndpoint
    {
        $importer = new ArticleImporter($this->store, new FakeTranslator(), ['VitexSoftware/v.s.cz' => []], sys_get_temp_dir());

        return new ArticleImportEndpoint($importer, $token, $limiter, $maxBody);
    }

    /**
     * @return array<string, string>
     */
    private function auth(): array
    {
        return ['authorization' => 'Bearer '.self::TOKEN];
    }

    private function body(): string
    {
        return (string) json_encode(['title' => 'v.s.cz v1.2.3 released', 'source_url' => self::URL, 'body_markdown' => '- one']);
    }
}
