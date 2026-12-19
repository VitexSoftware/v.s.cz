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
 * Reads AppStream DEP-11 YAML from the apt cache for repo.vitexsoftware.com
 * and provides per-package metadata (icon, summary, description, categories, URLs).
 */
class AppStream
{
    private static array $index = [];
    private static string $mediaBaseUrl = '';
    private static bool $loaded = false;

    public static function get(string $package): ?array
    {
        self::load();

        return self::$index[$package] ?? null;
    }

    public static function has(string $package): bool
    {
        self::load();

        return isset(self::$index[$package]);
    }

    public static function all(): array
    {
        self::load();

        return self::$index;
    }

    /**
     * Returns a locally cached icon path for the package, or null if none exists.
     */
    public static function localIconUrl(string $package): ?string
    {
        $package = preg_replace('/[^A-Za-z0-9_.+~-]/', '', $package);

        if ($package === '') {
            return null;
        }

        foreach (['svg', 'png', 'webp', 'jpg', 'jpeg'] as $ext) {
            $relative = 'img/deb/'.$package.'.'.$ext;

            if (is_file(__DIR__.'/../'.$relative)) {
                return $relative;
            }
        }

        return null;
    }

    /**
     * Returns a local icon path for the package, or null if unavailable.
     * Remote AppStream URLs are never emitted: missing icons use a generic fallback.
     */
    public static function iconUrl(string $package): ?string
    {
        return self::localIconUrl($package);
    }

    public static function mediaBaseUrl(): string
    {
        self::load();

        return self::$mediaBaseUrl;
    }

    /**
     * Returns the VCS (GitHub) browser URL from AppStream Url section.
     */
    public static function vcsBrowserUrl(string $package): ?string
    {
        $comp = self::get($package);

        return $comp['Url']['vcs-browser'] ?? null;
    }

    /**
     * Picks the best-matching localized value from a DEP-11 locale map
     * (e.g. a component's Name/Summary/Description field), preferring the
     * site's current language and falling back to English/neutral.
     *
     * @param array<string, string> $field   locale => value map
     * @param null|string           $locale2 ISO 639-1 code (e.g. 'cs'); current site locale when null
     */
    public static function localized(array $field, ?string $locale2 = null): string
    {
        if ($locale2 === null) {
            $locale2 = \Ease\Locale::singleton()->get2Code();
        }

        foreach ([$locale2, 'en-US', 'en', 'C'] as $loc) {
            if (!empty($field[$loc])) {
                return $field[$loc];
            }
        }

        return '';
    }

    private static function load(): void
    {
        if (self::$loaded) {
            return;
        }

        self::$loaded = true;

        $gz = self::findYamlGz();

        if ($gz === null || !file_exists($gz)) {
            return;
        }

        $content = gzdecode(file_get_contents($gz));

        if ($content === false) {
            return;
        }

        $docs = \yaml_parse($content, -1);

        if (!\is_array($docs)) {
            return;
        }

        foreach ($docs as $doc) {
            if (!\is_array($doc)) {
                continue;
            }

            // Header document — grab MediaBaseUrl
            if (isset($doc['MediaBaseUrl'])) {
                self::$mediaBaseUrl = rtrim($doc['MediaBaseUrl'], '/');

                continue;
            }

            // Component document — index by Package name
            if (isset($doc['Package'])) {
                self::$index[$doc['Package']] = $doc;
            }
        }
    }

    private static function findYamlGz(): ?string
    {
        // Search apt lists for the vitexsoftware DEP-11 Components file
        $candidates = glob('/var/lib/apt/lists/repo.vitexsoftware.com_dists_*_dep11_Components-amd64.yml.gz');

        if ($candidates) {
            // Prefer trixie; sort so newer distros come last
            sort($candidates);

            return end($candidates);
        }

        return null;
    }
}
