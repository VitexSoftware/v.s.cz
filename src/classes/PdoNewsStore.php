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
 * NewsStore backed by the "news" table through PDO.
 */
final class PdoNewsStore implements NewsStore
{
    public function __construct(private \PDO $pdo)
    {
    }

    public function findIdBySourceUrl(string $sourceUrl): ?int
    {
        $stmt = $this->pdo->prepare('SELECT id FROM news WHERE source_url = ? LIMIT 1');
        $stmt->execute([$sourceUrl]);
        $id = $stmt->fetchColumn();

        return $id === false ? null : (int) $id;
    }

    public function insertIfAbsent(array $row): array
    {
        $existing = $this->findIdBySourceUrl($row['source_url']);

        if ($existing !== null) {
            return [false, $existing];
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO news (title, text, DatCreate, author, language, source_url) VALUES (?, ?, ?, 0, ?, ?)',
        );

        try {
            $ok = $stmt->execute([$row['title'], $row['text'], $row['DatCreate'], $row['language'], $row['source_url']]);
        } catch (\PDOException $exc) {
            $ok = false;
            $duplicate = $exc->getCode() === '23000';

            if (!$duplicate) {
                throw $exc;
            }
        }

        if ($ok) {
            return [true, (int) $this->pdo->lastInsertId()];
        }

        // Lost a race against a concurrent import: the unique index on source_url rejected us.
        $existing = $this->findIdBySourceUrl($row['source_url']);

        if ($existing !== null) {
            return [false, $existing];
        }

        throw new \RuntimeException('Insert into news failed');
    }
}
