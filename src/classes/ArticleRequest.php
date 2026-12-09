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
 * Validated article import request.
 *
 * `title` and the body are in language `lang`. For lang=en the Czech
 * counterpart comes from `title_cs`/`body_cs` (same format as the primary
 * body: Markdown or HTML) or is translated; for lang=cs only a Czech row is stored.
 */
final class ArticleRequest
{
    public function __construct(
        public readonly string $title,
        public readonly string $sourceUrl,
        public readonly string $lang = 'en',
        public readonly ?string $bodyMarkdown = null,
        public readonly ?string $bodyHtml = null,
        public readonly ?string $repo = null,
        public readonly ?string $tag = null,
        public readonly ?string $publishedAt = null,
        public readonly ?string $titleCs = null,
        public readonly ?string $bodyCs = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data decoded JSON
     *
     * @throws ImportValidationException
     */
    public static function fromArray(array $data): self
    {
        $str = static function (string $key, bool $required = false) use ($data): ?string {
            $value = $data[$key] ?? null;

            if ($value === null || $value === '') {
                if ($required) {
                    throw new ImportValidationException("Field '{$key}' is required");
                }

                return null;
            }

            if (!\is_string($value)) {
                throw new ImportValidationException("Field '{$key}' must be a string");
            }

            return $value;
        };

        $lang = $str('lang') ?? 'en';

        if (!\in_array($lang, ['en', 'cs'], true)) {
            throw new ImportValidationException("Field 'lang' must be 'en' or 'cs'");
        }

        $markdown = $str('body_markdown');
        $html = $str('body_html');

        if ($markdown !== null && $html !== null) {
            throw new ImportValidationException("Use either 'body_markdown' or 'body_html', not both");
        }

        return new self(
            trim((string) $str('title', true)),
            trim((string) $str('source_url', true)),
            $lang,
            $markdown,
            $html,
            $str('repo'),
            $str('tag'),
            $str('published_at'),
            $str('title_cs'),
            $str('body_cs'),
        );
    }
}
