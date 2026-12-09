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
 * Translates text; returns null when the translation is not available.
 */
interface Translator
{
    public const KIND_TITLE = 'title';
    public const KIND_BODY = 'body';

    /**
     * @param string $kind self::KIND_TITLE or self::KIND_BODY
     */
    public function translate(string $text, string $targetLang, string $kind): ?string;
}
