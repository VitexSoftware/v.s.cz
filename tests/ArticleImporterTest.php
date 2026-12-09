<?php

declare(strict_types=1);

namespace VSCZ\Tests;

use PHPUnit\Framework\TestCase;
use VSCZ\ArticleImporter;
use VSCZ\ArticleRequest;
use VSCZ\ImportValidationException;
use VSCZ\Tests\Support\FakeTranslator;
use VSCZ\Tests\Support\InMemoryNewsStore;

final class ArticleImporterTest extends TestCase
{
    private const URL = 'https://github.com/VitexSoftware/v.s.cz/releases/tag/v1.2.3';

    private InMemoryNewsStore $store;
    private FakeTranslator $translator;
    private ArticleImporter $importer;

    protected function setUp(): void
    {
        $this->store = new InMemoryNewsStore();
        $this->translator = new FakeTranslator();
        $this->importer = $this->makeImporter($this->translator);
    }

    public function testInsertsBothLanguages(): void
    {
        $results = $this->importer->import($this->request());

        self::assertSame(['en', 'cs'], array_column($results, 'lang'));
        self::assertSame(['inserted', 'inserted'], array_column($results, 'status'));
        self::assertSame(self::URL.'#en', $this->store->rows[self::URL.'#en']['source_url']);
        self::assertSame('v.s.cz v1.2.3 released', $this->store->rows[self::URL.'#en']['title']);
        self::assertSame('[cs] v.s.cz v1.2.3 released', $this->store->rows[self::URL.'#cs']['title']);
        self::assertSame('2026-12-01 10:00:00', $this->store->rows[self::URL.'#en']['DatCreate']);
        self::assertStringContainsString('<li>one</li>', $this->store->rows[self::URL.'#en']['text']);
        self::assertStringContainsString('Zobrazit vydání na GitHub', $this->store->rows[self::URL.'#cs']['text']);
    }

    public function testSecondCallIsSkippedWithSameIds(): void
    {
        $first = $this->importer->import($this->request());
        $callsAfterFirst = $this->translator->calls;
        $second = $this->importer->import($this->request());

        self::assertSame(['skipped', 'skipped'], array_column($second, 'status'));
        self::assertSame(array_column($first, 'id'), array_column($second, 'id'));
        self::assertCount(2, $this->store->rows);
        self::assertSame($callsAfterFirst, $this->translator->calls, 'no translation for skipped rows');
    }

    public function testOnlyMissingLanguageIsInserted(): void
    {
        $this->store->insertIfAbsent(['title' => 't', 'text' => 'x', 'DatCreate' => '2026-01-01 00:00:00', 'language' => 'en', 'source_url' => self::URL.'#en']);

        $results = $this->importer->import($this->request());

        self::assertSame(['skipped', 'inserted'], array_column($results, 'status'));
    }

    public function testCzechOnlyRequest(): void
    {
        $results = $this->importer->import($this->request(['lang' => 'cs']));

        self::assertSame(['cs'], array_column($results, 'lang'));
        self::assertSame(0, $this->translator->calls);
    }

    public function testRepositoryNotInAllowlist(): void
    {
        $this->expectException(ImportValidationException::class);
        $this->importer->import($this->request(['source_url' => 'https://github.com/evil/repo/releases/tag/v1']));
    }

    public function testMalformedSourceUrl(): void
    {
        $this->expectException(ImportValidationException::class);
        $this->importer->import($this->request(['source_url' => 'https://example.com/VitexSoftware/v.s.cz/releases/tag/v1']));
    }

    public function testRepoAndTagMustMatchUrl(): void
    {
        try {
            $this->importer->import($this->request(['tag' => 'v9']));
            self::fail('tag mismatch accepted');
        } catch (ImportValidationException) {
            self::assertSame([], $this->store->rows);
        }

        $this->expectException(ImportValidationException::class);
        $this->importer->import($this->request(['repo' => 'other']));
    }

    public function testScriptsAndUnsafeLinksAreRemovedFromMarkdown(): void
    {
        $this->importer->import($this->request([
            'body_markdown' => "hello <script>alert(1)</script>\n\n[x](javascript:alert(1)) <img src=x onerror=alert(2)>",
        ]));
        $text = $this->store->rows[self::URL.'#en']['text'];

        self::assertStringNotContainsString('<script', $text);
        self::assertStringNotContainsString('javascript:', $text);
        self::assertStringNotContainsString('onerror', $text);
        self::assertStringContainsString('hello', $text);
    }

    public function testBodyHtmlIsSanitized(): void
    {
        $this->importer->import($this->request([
            'body_markdown' => null,
            'body_html' => '<p onclick="x()">ok</p><iframe src="https://evil"></iframe><a href="javascript:evil()">l</a>',
        ]));
        $text = $this->store->rows[self::URL.'#en']['text'];

        self::assertStringContainsString('<p>ok</p>', $text);
        self::assertStringNotContainsString('iframe', $text);
        self::assertStringNotContainsString('onclick', $text);
        self::assertStringNotContainsString('javascript:', $text);
    }

    public function testFallsBackToOriginalWhenTranslationUnavailable(): void
    {
        $importer = $this->makeImporter(new FakeTranslator(false));
        $importer->import($this->request());

        self::assertSame('v.s.cz v1.2.3 released', $this->store->rows[self::URL.'#cs']['title']);
        self::assertStringContainsString('<li>one</li>', $this->store->rows[self::URL.'#cs']['text']);
    }

    public function testSuppliedCzechTextIsNotTranslated(): void
    {
        $this->importer->import($this->request(['title_cs' => 'Vydání 1.2.3', 'body_cs' => '- jedna']));

        self::assertSame(0, $this->translator->calls);
        self::assertSame('Vydání 1.2.3', $this->store->rows[self::URL.'#cs']['title']);
        self::assertStringContainsString('<li>jedna</li>', $this->store->rows[self::URL.'#cs']['text']);
    }

    public function testTooLongTitleAndTooLargeBodyAreRejected(): void
    {
        try {
            $this->importer->import($this->request(['title' => str_repeat('x', 129)]));
            self::fail('long title accepted');
        } catch (ImportValidationException) {
        }

        $this->expectException(ImportValidationException::class);
        $this->importer->import($this->request(['body_markdown' => str_repeat("word \n\n", 20000)]));
    }

    private function makeImporter(FakeTranslator $translator): ArticleImporter
    {
        return new ArticleImporter(
            $this->store,
            $translator,
            ['VitexSoftware/v.s.cz' => []],
            sys_get_temp_dir(),
        );
    }

    /**
     * @param array<string, mixed> $override
     */
    private function request(array $override = []): ArticleRequest
    {
        return ArticleRequest::fromArray($override + [
            'title' => 'v.s.cz v1.2.3 released',
            'source_url' => self::URL,
            'lang' => 'en',
            'body_markdown' => "- one\n- two",
            'published_at' => '2026-12-01T11:00:00+01:00',
        ]);
    }
}
