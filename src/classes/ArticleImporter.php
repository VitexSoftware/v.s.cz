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

use League\CommonMark\GithubFlavoredMarkdownConverter;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerInterface;

/**
 * Stores release notes as articles in the "news" table.
 *
 * Shared by the HTTPS endpoint (api/article-import.php) and the CLI
 * importer (data/import_releases.php). One release produces one row per
 * language, distinguished by the "#en" / "#cs" suffix of source_url.
 */
final class ArticleImporter
{
    public const MAX_TITLE_CHARS = 128;
    public const MAX_TEXT_BYTES = 65535; // MySQL TEXT

    private const LABELS = [
        'en' => 'View release on GitHub →',
        'cs' => 'Zobrazit vydání na GitHub →',
    ];

    private HtmlSanitizerInterface $sanitizer;
    private GithubFlavoredMarkdownConverter $converter;

    /**
     * @param array<string, mixed> $allowedRepos "Owner/Repo" => metadata (data/github_repos.php)
     * @param string               $webRoot      directory with img/ (logos)
     */
    public function __construct(
        private NewsStore $store,
        private Translator $translator,
        private array $allowedRepos,
        private string $webRoot,
        ?HtmlSanitizerInterface $sanitizer = null,
    ) {
        $this->sanitizer = $sanitizer ?? HtmlSanitizerFactory::create();
        // Same converter setup as the original importer; raw HTML is passed
        // through the sanitizer afterwards and unsafe link schemes are refused.
        $this->converter = new GithubFlavoredMarkdownConverter(['html_input' => 'allow', 'allow_unsafe_links' => false]);
    }

    /**
     * @return array<string> languages stored for a request in $lang
     */
    public static function targetLanguages(string $lang): array
    {
        return $lang === 'cs' ? ['cs'] : ['en', 'cs'];
    }

    /**
     * Are all language variants of the release already stored?
     */
    public function isImported(string $sourceUrl, string $lang = 'en'): bool
    {
        $base = self::baseUrl($sourceUrl);

        foreach (self::targetLanguages($lang) as $language) {
            if ($this->store->findIdBySourceUrl($base.'#'.$language) === null) {
                return false;
            }
        }

        return true;
    }

    /**
     * @return array<int, array{lang: string, status: string, id: int, source_url: string}>
     *
     * @throws ImportValidationException
     */
    public function import(ArticleRequest $request): array
    {
        $ref = $this->parseSourceUrl($request->sourceUrl);

        if ($request->repo !== null && !\in_array($request->repo, [$ref['repo'], $ref['owner'].'/'.$ref['repo']], true)) {
            throw new ImportValidationException("Field 'repo' does not match source_url");
        }

        if ($request->tag !== null && $request->tag !== $ref['tag']) {
            throw new ImportValidationException("Field 'tag' does not match source_url");
        }

        if ($request->title === '') {
            throw new ImportValidationException("Field 'title' must not be empty");
        }

        $published = $this->normalizeDate($request->publishedAt);
        $results = [];
        $rows = [];

        foreach (self::targetLanguages($request->lang) as $language) {
            $url = $ref['base'].'#'.$language;
            $existing = $this->store->findIdBySourceUrl($url);

            if ($existing !== null) {
                $results[$language] = ['lang' => $language, 'status' => 'skipped', 'id' => $existing, 'source_url' => $url];

                continue;
            }

            // Content (and the slow translation) is built only for rows that are really missing.
            [$title, $body] = $this->contentFor($language, $request);
            $text = $this->buildArticleHtml($ref['repo'], $ref['tag'], $body, $ref['base'], $language);

            if (mb_strlen($title) > self::MAX_TITLE_CHARS) {
                if ($language === $request->lang) {
                    throw new ImportValidationException('Title is longer than '.self::MAX_TITLE_CHARS.' characters');
                }

                $title = mb_substr($title, 0, self::MAX_TITLE_CHARS);
            }

            if (\strlen($text) > self::MAX_TEXT_BYTES) {
                throw new ImportValidationException('Article is larger than '.self::MAX_TEXT_BYTES.' bytes after rendering');
            }

            $rows[$language] = ['title' => $title, 'text' => $text, 'DatCreate' => $published, 'language' => $language, 'source_url' => $url];
        }

        foreach ($rows as $language => $row) {
            [$inserted, $id] = $this->store->insertIfAbsent($row);
            $results[$language] = ['lang' => $language, 'status' => $inserted ? 'inserted' : 'skipped', 'id' => $id, 'source_url' => $row['source_url']];
        }

        $ordered = [];

        foreach (self::targetLanguages($request->lang) as $language) {
            $ordered[] = $results[$language];
        }

        return $ordered;
    }

    /**
     * Release URL without the language fragment.
     */
    public static function baseUrl(string $sourceUrl): string
    {
        return (string) preg_replace('/#.*$/', '', trim($sourceUrl));
    }

    /**
     * @return array{base: string, owner: string, repo: string, tag: string}
     *
     * @throws ImportValidationException
     */
    private function parseSourceUrl(string $sourceUrl): array
    {
        $base = self::baseUrl($sourceUrl);

        if (!preg_match('#^https://github\.com/([A-Za-z0-9_.-]+)/([A-Za-z0-9_.-]+)/releases/tag/([A-Za-z0-9._+~%/-]{1,100})$#', $base, $m)) {
            throw new ImportValidationException("Field 'source_url' must look like https://github.com/<owner>/<repo>/releases/tag/<tag>");
        }

        if (!isset($this->allowedRepos[$m[1].'/'.$m[2]])) {
            throw new ImportValidationException('Repository is not allowed');
        }

        return ['base' => $base, 'owner' => $m[1], 'repo' => $m[2], 'tag' => $m[3]];
    }

    private function normalizeDate(?string $publishedAt): string
    {
        if ($publishedAt === null) {
            return (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
        }

        try {
            $date = new \DateTimeImmutable($publishedAt);
        } catch (\Exception) {
            throw new ImportValidationException("Field 'published_at' is not a valid date");
        }

        // Stored as UTC wall clock, like the articles imported before.
        return $date->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d H:i:s');
    }

    /**
     * @return array{0: string, 1: string} title and sanitized body HTML
     */
    private function contentFor(string $language, ArticleRequest $request): array
    {
        $isHtml = $request->bodyHtml !== null;
        $primaryBody = $request->bodyHtml ?? $request->bodyMarkdown ?? '';

        if ($language === $request->lang) {
            return [$request->title, $this->render($primaryBody, $isHtml)];
        }

        // Czech counterpart of an English article.
        $title = $request->titleCs
            ?? $this->translator->translate($request->title, $language, Translator::KIND_TITLE)
            ?? $request->title;
        $body = $request->bodyCs;

        if ($body === null && trim($primaryBody) !== '') {
            $body = $this->translator->translate($primaryBody, $language, Translator::KIND_BODY) ?? $primaryBody;
        }

        return [trim($title), $this->render($body ?? '', $isHtml)];
    }

    private function render(string $content, bool $isHtml): string
    {
        if (trim($content) === '') {
            return '';
        }

        $html = $isHtml ? $content : $this->converter->convert($content)->getContent();

        return $this->sanitizer->sanitize($html);
    }

    private function buildArticleHtml(string $repoName, string $tag, string $bodyHtml, string $githubUrl, string $language): string
    {
        $e = static fn (string $s): string => htmlspecialchars($s, \ENT_QUOTES | \ENT_SUBSTITUTE, 'UTF-8');
        $logo = $e($this->resolveLogoUrl($repoName));
        $name = $e($repoName);
        $tagE = $e($tag);
        $url = $e($githubUrl);
        $label = $e(self::LABELS[$language] ?? self::LABELS['en']);

        return <<<HTML
<div class="release-info d-flex align-items-center gap-3 mb-4">
  <img src="{$logo}" alt="{$name}" style="height:48px;object-fit:contain;flex-shrink:0">
  <div>
    <h4 class="mb-0">{$name}</h4>
    <span class="badge bg-secondary">{$tagE}</span>
  </div>
</div>
{$bodyHtml}
<div class="mt-3">
  <a href="{$url}" class="btn btn-sm btn-outline-dark" target="_blank" rel="noopener">
    {$label}
  </a>
</div>
HTML;
    }

    private function resolveLogoUrl(string $repoName): string
    {
        foreach (["img/{$repoName}.svg", "img/deb/{$repoName}.svg", "img/{$repoName}.png", "img/deb/{$repoName}.png"] as $path) {
            if (is_file($this->webRoot.'/'.$path)) {
                return $path;
            }
        }

        return 'img/github.svg';
    }
}
