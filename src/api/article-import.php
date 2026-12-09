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

/*
 * POST /api/article-import.php — machine import of one release article.
 *
 * Authorization: Bearer <ARTICLE_IMPORT_TOKEN from /etc/vscz.env>
 * See README.md for the request format.
 */

require_once __DIR__.'/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

$authorization = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';

if ($authorization === '' && \function_exists('apache_request_headers')) {
    foreach (apache_request_headers() as $name => $value) {
        if (strcasecmp($name, 'Authorization') === 0) {
            $authorization = $value;
        }
    }
}

$maxBytes = ArticleImportEndpoint::MAX_BODY_BYTES;
// Read one byte more than allowed, enough to detect oversized bodies without buffering them.
$input = fopen('php://input', 'r');
$rawBody = $input ? (string) stream_get_contents($input, $maxBytes + 1) : '';

try {
    $importer = new ArticleImporter(
        new PdoNewsStore((new News())->getFluentPDO()->getPdo()),
        TranslatorFactory::fromConfig(),
        require __DIR__.'/../data/github_repos.php',
        VSCZ_WEB_ROOT,
    );
    $endpoint = new ArticleImportEndpoint(
        $importer,
        (string) \Ease\Shared::cfg('ARTICLE_IMPORT_TOKEN'),
        new FileRateLimiter(sys_get_temp_dir().'/vscz-article-import'),
    );

    // Translation by a local LLM may take a while.
    set_time_limit(300);
    [$status, $document] = $endpoint->handle(
        $_SERVER['REQUEST_METHOD'] ?? 'GET',
        ['authorization' => $authorization],
        $rawBody,
        $_SERVER['REMOTE_ADDR'] ?? 'unknown',
    );
} catch (\Throwable $exc) {
    error_log('article-import failed: '.$exc->getMessage());
    [$status, $document] = [500, ['error' => 'Internal error']];
}

if ($status === 405) {
    header('Allow: POST');
}

http_response_code($status);
echo json_encode($document, \JSON_UNESCAPED_UNICODE | \JSON_UNESCAPED_SLASHES | \JSON_PRETTY_PRINT), "\n";
