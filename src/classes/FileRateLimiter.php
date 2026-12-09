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
 * Sliding-window rate limiter keeping one timestamp file per key.
 */
final class FileRateLimiter
{
    public function __construct(
        private string $directory,
        private int $limit = 30,
        private int $windowSeconds = 3600,
    ) {
    }

    /**
     * Register an attempt; false when the key exceeded its limit.
     */
    public function hit(string $key, ?int $now = null): bool
    {
        $now ??= time();

        if (!is_dir($this->directory) && !@mkdir($this->directory, 0700, true) && !is_dir($this->directory)) {
            return true; // cannot limit — fail open rather than block imports
        }

        $handle = @fopen($this->directory.'/'.sha1($key).'.json', 'c+');

        if ($handle === false || !flock($handle, \LOCK_EX)) {
            return true;
        }

        $stored = json_decode((string) stream_get_contents($handle), true);
        $times = array_values(array_filter(
            \is_array($stored) ? $stored : [],
            fn ($t): bool => \is_int($t) && $t > $now - $this->windowSeconds,
        ));
        $allowed = \count($times) < $this->limit;

        if ($allowed) {
            $times[] = $now;
        }

        ftruncate($handle, 0);
        rewind($handle);
        fwrite($handle, json_encode($times));
        flock($handle, \LOCK_UN);
        fclose($handle);

        return $allowed;
    }
}
