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
 * HTTP logic of POST /api/article-import.php, independent of the SAPI.
 */
final class ArticleImportEndpoint
{
    public const MAX_BODY_BYTES = 262144; // 256 KiB

    public function __construct(
        private ArticleImporter $importer,
        private string $token,
        private ?FileRateLimiter $limiter = null,
        private int $maxBodyBytes = self::MAX_BODY_BYTES,
    ) {
    }

    /**
     * @param array<string, string> $headers  header names in lower case
     * @param string                $rawBody  request body, read at most maxBodyBytes + 1 bytes
     * @param string                $clientIp
     *
     * @return array{0: int, 1: array<string, mixed>} HTTP status and JSON document
     */
    public function handle(string $method, array $headers, string $rawBody, string $clientIp): array
    {
        if (strtoupper($method) !== 'POST') {
            return [405, ['error' => 'Method not allowed, use POST']];
        }

        // Empty configured token disables the endpoint completely.
        if ($this->token === '') {
            return [403, ['error' => 'Forbidden']];
        }

        // Every attempt counts, successful or not, so guessing the token is throttled too.
        if ($this->limiter !== null && !$this->limiter->hit($clientIp)) {
            return [429, ['error' => 'Too many requests']];
        }

        $provided = '';

        if (preg_match('/^Bearer\s+(\S+)$/i', trim($headers['authorization'] ?? ''), $m)) {
            $provided = $m[1];
        }

        if ($provided === '' || !hash_equals($this->token, $provided)) {
            return [403, ['error' => 'Forbidden']];
        }

        if (\strlen($rawBody) > $this->maxBodyBytes) {
            return [413, ['error' => 'Request body too large (limit '.$this->maxBodyBytes.' bytes)']];
        }

        $data = json_decode($rawBody, true);

        if (!\is_array($data) || array_is_list($data)) {
            return [400, ['error' => 'Body must be a JSON object']];
        }

        try {
            $results = $this->importer->import(ArticleRequest::fromArray($data));
        } catch (ImportValidationException $exc) {
            return [422, ['error' => $exc->getMessage()]];
        }

        $inserted = array_filter($results, static fn (array $r): bool => $r['status'] === 'inserted');
        // Never log the token or the body, just what was stored.
        error_log('article-import: '.($inserted ? 'inserted' : 'skipped').' '.($results[0]['source_url'] ?? ''));

        return [200, [
            'status' => $inserted ? 'inserted' : 'skipped',
            'id' => $results[0]['id'],
            'articles' => $results,
        ]];
    }
}
