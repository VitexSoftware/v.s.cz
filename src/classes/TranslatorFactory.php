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
 * Creates the translator configured in /etc/vscz.env
 * (TRANSLATE_LLM_URL, TRANSLATE_LLM_MODEL, TRANSLATE_LLM_API_KEY, TRANSLATE_LLM_TIMEOUT).
 */
final class TranslatorFactory
{
    /**
     * @param callable(string): mixed $cfg configuration reader (key) => value
     */
    public static function create(callable $cfg): Translator
    {
        $url = trim((string) $cfg('TRANSLATE_LLM_URL'));

        if ($url === '') {
            return new NullTranslator();
        }

        $timeout = (int) $cfg('TRANSLATE_LLM_TIMEOUT');

        return new OpenAiCompatibleTranslator(
            $url,
            trim((string) $cfg('TRANSLATE_LLM_MODEL')),
            trim((string) $cfg('TRANSLATE_LLM_API_KEY')),
            $timeout > 0 ? $timeout : 120,
        );
    }

    public static function fromConfig(): Translator
    {
        return self::create(static fn (string $key) => \Ease\Shared::cfg($key));
    }
}
