<?php

declare(strict_types=1);

namespace VSCZ\Tests\Support;

use VSCZ\Translator;

final class FakeTranslator implements Translator
{
    public int $calls = 0;

    public function __construct(private bool $available = true)
    {
    }

    public function translate(string $text, string $targetLang, string $kind): ?string
    {
        ++$this->calls;

        return $this->available ? "[{$targetLang}] {$text}" : null;
    }
}
