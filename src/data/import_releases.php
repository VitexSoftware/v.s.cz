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

if (\PHP_SAPI !== 'cli') {
    http_response_code(403);

    exit('CLI only');
}

require_once __DIR__.'/../includes/bootstrap.php';

// --- CLI argument parsing ---
$opts = getopt('', ['dry-run', 'repo:', 'limit:', 'prereleases']);
$dryRun = isset($opts['dry-run']);
$onlyRepo = $opts['repo'] ?? null;
$releaseLimit = (int) ($opts['limit'] ?? 20);
$includePre = isset($opts['prereleases']);

if ($dryRun) {
    echo "[DRY-RUN] No DB writes will happen.\n";
}

// --- Setup ---
$allRepos = require __DIR__.'/github_repos.php';
$translator = TranslatorFactory::fromConfig();

if ($translator instanceof NullTranslator) {
    echo "[WARN] TRANSLATE_LLM_URL not set — Czech articles will fall back to the English text.\n";
}

$realStore = new PdoNewsStore((new News())->getFluentPDO()->getPdo());
$store = $dryRun
    ? new class($realStore) implements NewsStore {
        public function __construct(private NewsStore $real)
        {
        }

        public function findIdBySourceUrl(string $sourceUrl): ?int
        {
            return $this->real->findIdBySourceUrl($sourceUrl);
        }

        public function insertIfAbsent(array $row): array
        {
            echo "  [DRY] Would insert: [{$row['language']}] {$row['title']}\n";

            return [true, 0];
        }
    }
    : $realStore;
$importer = new ArticleImporter($store, $translator, $allRepos, VSCZ_WEB_ROOT);

$repos = array_filter(
    $allRepos,
    static fn (string $k): bool => str_starts_with($k, 'VitexSoftware/'),
    \ARRAY_FILTER_USE_KEY,
);

if ($onlyRepo) {
    $key = str_starts_with($onlyRepo, 'VitexSoftware/') ? $onlyRepo : 'VitexSoftware/'.$onlyRepo;
    $repos = isset($repos[$key]) ? [$key => $repos[$key]] : [];

    if (empty($repos)) {
        echo "[ERROR] Repo '{$key}' not found in github_repos.php\n";

        exit(1);
    }
}

$totalInserted = 0;
$totalSkipped = 0;
$totalErrors = 0;

// --- Main loop ---
foreach ($repos as $repoPath => $_meta) {
    $repoName = substr($repoPath, \strlen('VitexSoftware/'));

    echo "\n[{$repoPath}]\n";

    $listJson = shell_exec(
        sprintf(
            'gh release list --repo %s --json tagName,name,publishedAt,isPrerelease --limit %d 2>/dev/null',
            escapeshellarg($repoPath),
            $releaseLimit,
        ),
    );

    if (!$listJson) {
        echo "  No releases or error.\n";

        continue;
    }

    $releases = json_decode($listJson, true);

    if (empty($releases)) {
        echo "  No releases.\n";

        continue;
    }

    foreach ($releases as $rel) {
        if ($rel['isPrerelease'] && !$includePre) {
            continue;
        }

        $tag = $rel['tagName'];
        $sourceUrl = "https://github.com/{$repoPath}/releases/tag/{$tag}";

        // Skip without calling GitHub when both language versions already exist
        if ($importer->isImported($sourceUrl)) {
            echo "  SKIP {$tag} (already imported)\n";
            ++$totalSkipped;

            continue;
        }

        // Fetch full release details
        $viewJson = shell_exec(
            sprintf(
                'gh release view %s --repo %s --json name,tagName,body,url,publishedAt 2>/dev/null',
                escapeshellarg($tag),
                escapeshellarg($repoPath),
            ),
        );

        if (!$viewJson) {
            echo "  ERROR fetching {$tag}\n";
            ++$totalErrors;

            continue;
        }

        $data = json_decode($viewJson, true);

        try {
            $results = $importer->import(new ArticleRequest(
                "{$repoName} {$tag} released",
                $sourceUrl,
                'en',
                $data['body'] ?? '',
                null,
                null,
                null,
                $data['publishedAt'] ?? null,
            ));
        } catch (\Throwable $exc) {
            echo "  ! {$tag} import failed: ".$exc->getMessage()."\n";
            ++$totalErrors;

            continue;
        }

        foreach ($results as $result) {
            $lang = strtoupper($result['lang']);

            if ($result['status'] === 'inserted') {
                echo "  + {$lang} {$tag}\n";
                ++$totalInserted;
            } else {
                echo "  = {$lang} {$tag} (exists)\n";
            }
        }
    }
}

echo "\nDone. Inserted: {$totalInserted} | Skipped: {$totalSkipped} | Errors: {$totalErrors}\n";
