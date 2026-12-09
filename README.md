# v.s.cz

![Packaging: deb](https://img.shields.io/badge/packaging-.deb-red?logo=debian&logoColor=white)

Vitex Software homepage code

See https://vitexsoftware.cz/ to see code in action. 

Site use EaseFramework 

http://v.s.cz/ease.php


## Article import API (release notes)

`POST https://vitexsoftware.com/api/article-import.php` stores a finished release
article in the `news` table. It is idempotent (dedup by `source_url`), so the caller
never touches the production database.

### Server setup

In `/etc/vscz.env` (mode `0640 root:www-data`, preserved across package upgrades):

```
ARTICLE_IMPORT_TOKEN=<output of: openssl rand -hex 32>
# Translation by a local OpenAI-compatible LLM (optional; without URL the English text is reused)
TRANSLATE_LLM_URL=http://10.11.182.105:8080/v1   # llama.cpp; Ollama: http://10.11.182.99:11434/v1
TRANSLATE_LLM_MODEL=                              # optional, see GET /v1/models
TRANSLATE_LLM_API_KEY=any-non-empty-string
TRANSLATE_LLM_TIMEOUT=120
```

An empty `ARTICLE_IMPORT_TOKEN` disables the endpoint (always 403).

### Request

`Authorization: Bearer <token>`, `Content-Type: application/json`, body up to 256 KiB.

| field | required | notes |
|---|---|---|
| `title` | yes | max 128 chars |
| `source_url` | yes | `https://github.com/<owner>/<repo>/releases/tag/<tag>`; `owner/repo` must be in `src/data/github_repos.php` |
| `lang` | no | `en` (default; stores `en` + `cs`) or `cs` (stores only `cs`) |
| `body_markdown` / `body_html` | one of | HTML is sanitized (symfony/html-sanitizer) |
| `repo`, `tag` | no | must match `source_url` |
| `published_at` | no | ISO 8601, stored as UTC |
| `title_cs`, `body_cs` | no | Czech counterpart for `lang=en`, same format as the primary body; skips translation |

Rows are stored as `<source_url>#en` / `#cs`. Response `200`:
`{"status":"inserted|skipped","id":N,"articles":[{"lang","status","id","source_url"}]}`.
Errors: 400 bad JSON, 403 token, 405 method, 413 body too large, 422 validation
(e.g. repository not allowed), 429 rate limit (30/h per IP; behind a reverse proxy all callers share one bucket), 500 internal.

```sh
curl -s -H "Authorization: Bearer $TOKEN" -d @article.json https://vitexsoftware.com/api/article-import.php
```

### Release skill, step 19

```sh
TOKEN=${VSCZ_ARTICLE_IMPORT_TOKEN:-$(cat ~/.config/vscz/article-import-token)}
gh release view "$TAG" --repo "$REPO" --json name,tagName,body,url,publishedAt \
 | jq '{title: "\(.name // .tagName) released", source_url: .url, repo: ($ARGS.named.r), tag: .tagName,
        body_markdown: .body, published_at: .publishedAt}' --arg r "${REPO#*/}" \
 | curl -fsS -H "Authorization: Bearer $TOKEN" -d @- https://vitexsoftware.com/api/article-import.php
```

A new repository is accepted only after a package with the updated `github_repos.php` is deployed.

### CLI import and tests

`php /usr/share/vitexsoftware.cz/data/import_releases.php [--repo=X] [--limit=N] [--dry-run]`
(needs `gh`; CLI only). Tests: `vendor/bin/phpunit`.
