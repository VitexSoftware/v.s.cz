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
 * Storage of imported articles (table "news").
 */
interface NewsStore
{
    /**
     * Id of the article with the given source_url, or null.
     */
    public function findIdBySourceUrl(string $sourceUrl): ?int;

    /**
     * Insert the row unless its source_url exists already.
     *
     * @param array{title: string, text: string, DatCreate: string, language: string, source_url: string} $row
     *
     * @return array{0: bool, 1: int} [inserted?, id of the (new or existing) row]
     */
    public function insertIfAbsent(array $row): array;
}
