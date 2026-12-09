<?php

declare(strict_types=1);

namespace VSCZ\Tests\Support;

use VSCZ\NewsStore;

final class InMemoryNewsStore implements NewsStore
{
    /** @var array<string, array<string, string>> */
    public array $rows = [];
    private int $nextId = 1;
    /** @var array<string, int> */
    private array $ids = [];

    public function findIdBySourceUrl(string $sourceUrl): ?int
    {
        return $this->ids[$sourceUrl] ?? null;
    }

    public function insertIfAbsent(array $row): array
    {
        if (isset($this->ids[$row['source_url']])) {
            return [false, $this->ids[$row['source_url']]];
        }

        $id = $this->nextId++;
        $this->ids[$row['source_url']] = $id;
        $this->rows[$row['source_url']] = $row;

        return [true, $id];
    }
}
