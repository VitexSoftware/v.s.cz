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

require_once 'includes/VSInit.php';

$oPage->addItem(new ui\PageTop(_('Projects')));

$allRepos = require __DIR__.'/data/github_repos.php';

$vsRepos = array_filter(
    $allRepos,
    static fn (string $k): bool => str_starts_with($k, 'VitexSoftware/'),
    \ARRAY_FILTER_USE_KEY,
);

ksort($vsRepos);

// Manual overrides for live demo instances not present in the auto-generated GitHub data.
$demoLinks = [
    'VitexSoftware/thermoservice' => 'https://thermoservice.vitexsoftware.com/',
];

$languages = [];
$totalStars = 0;
$totalForks = 0;

foreach ($vsRepos as $meta) {
    $lang = $meta['language'] ?? '';

    if ($lang) {
        $languages[$lang] = ($languages[$lang] ?? 0) + 1;
    }

    $totalStars += (int) ($meta['stars'] ?? 0);
    $totalForks += (int) ($meta['forks'] ?? 0);
}

arsort($languages);

$projectCount = \count($vsRepos);
$languageCount = \count($languages);

$langColors = [
    'PHP' => 'primary',
    'Python' => 'warning',
    'Shell' => 'success',
    'JavaScript' => 'danger',
    'C++' => 'info',
    'CSS' => 'secondary',
    'Dart' => 'primary',
    'Go' => 'info',
    'Rust' => 'danger',
    'Java' => 'warning',
    'TypeScript' => 'primary',
];

$langBadge = static function (string $lang) use ($langColors): string {
    $color = $langColors[$lang] ?? 'secondary';

    return '<span class="badge bg-'.$color.'">'.htmlspecialchars($lang).'</span>';
};

$langIcons = [
    'PHP' => 'fa-brands fa-php',
    'Python' => 'fa-brands fa-python',
    'JavaScript' => 'fa-brands fa-js',
    'TypeScript' => 'fa-brands fa-js',
    'CSS' => 'fa-brands fa-css3-alt',
    'HTML' => 'fa-brands fa-html5',
    'Shell' => 'fa-solid fa-terminal',
    'Dockerfile' => 'fa-brands fa-docker',
    'Rust' => 'fa-brands fa-rust',
    'Ruby' => 'fa-solid fa-gem',
    'Makefile' => 'fa-solid fa-gears',
];

$langIcon = static function (string $lang) use ($langIcons): string {
    $icon = $langIcons[$lang] ?? 'fa-solid fa-code';

    return '<span class="project-icon" aria-hidden="true"><i class="'.$icon.'"></i></span>';
};

// Logos already used elsewhere on the site (homepage carousel, AppStream cache).
$logoExts = ['svg', 'png', 'jpg', 'gif'];
$logoDirs = ['img', 'img/deb'];

$projectLogo = static function (string $name) use ($logoExts, $logoDirs): ?string {
    $base = strtolower($name);

    foreach ($logoDirs as $dir) {
        foreach ($logoExts as $ext) {
            if (is_file(__DIR__.'/'.$dir.'/'.$base.'.'.$ext)) {
                return $dir.'/'.$base.'.'.$ext;
            }
        }
    }

    return null;
};

$short = static function (string $text, int $words = 8): string {
    $text = trim(preg_replace('/\s+/', ' ', $text));
    $parts = preg_split('/\s+/', $text) ?: [];

    if (\count($parts) > $words) {
        return htmlspecialchars(implode(' ', \array_slice($parts, 0, $words)).'…');
    }

    return htmlspecialchars($text);
};

$formatNumber = static fn (int $n): string => number_format($n, 0, ',', ' ');

$hideAfter = 18;
$cards = '';
$index = 0;

foreach ($vsRepos as $repoPath => $meta) {
    $name = substr($repoPath, \strlen('VitexSoftware/'));
    $description = (string) ($meta['description'] ?? '');
    $language = (string) ($meta['language'] ?? '');
    $stars = (int) ($meta['stars'] ?? 0);
    $forks = (int) ($meta['forks'] ?? 0);
    $topics = $meta['topics'] ?? [];
    $pushedAt = (string) ($meta['pushedAt'] ?? '');
    $ghUrl = 'https://github.com/'.$repoPath;
    $search = strtolower($name.' '.$description.' '.$language.' '.implode(' ', $topics));
    $logoPath = $projectLogo($name);
    $hiddenClass = $index >= $hideAfter ? ' is-hidden' : '';
    $iconMarkup = $logoPath !== null
        ? '<img src="'.$logoPath.'" alt="" width="44" height="44" loading="lazy">'
        : $langIcon($language);

    $metaRow = '<div class="project-meta">';

    if ($language) {
        $metaRow .= $langBadge($language);
    }

    $metaRow .= '<span title="'.htmlspecialchars(_('Stars')).'"><i class="fa-solid fa-star" aria-hidden="true"></i> '.$stars.'</span>'
        .'<span title="'.htmlspecialchars(_('Forks')).'"><i class="fa-solid fa-code-fork" aria-hidden="true"></i> '.$forks.'</span>';

    if ($pushedAt !== '') {
        $metaRow .= '<span>'.$pushedAt.'</span>';
    }

    $metaRow .= '</div>';

    $demo = '';

    if (isset($demoLinks[$repoPath])) {
        $demo = '<div><a class="btn btn-sm btn-line" href="'.$demoLinks[$repoPath].'">'._('Live demo').'</a></div>';
    }

    $cards .= <<<HTML
<article class="project-card{$hiddenClass}" data-name="{$name}" data-lang="{$language}" data-search="{$search}">
  <div class="project-head">{$iconMarkup}<h3><a href="{$ghUrl}" title="{$name}">{$name}</a></h3></div>
  <p class="project-desc">{$short($description)}</p>
  {$metaRow}
  {$demo}
</article>
HTML;

    ++$index;
}

$langButtons = '<button class="btn btn-sm btn-line active" type="button" data-lang="" onclick="setLang(this)">'._('All').' <span class="badge bg-secondary">'.$projectCount.'</span></button>';

foreach ($languages as $lang => $count) {
    $langButtons .= '<button class="btn btn-sm btn-line" type="button" data-lang="'.htmlspecialchars($lang).'" onclick="setLang(this)">'.htmlspecialchars($lang).' <span class="badge bg-secondary">'.$count.'</span></button>';
}

$topLanguageRows = '';

foreach (\array_slice($languages, 0, 6, true) as $lang => $count) {
    $topLanguageRows .= '<li><span>'.htmlspecialchars($lang).'</span><b>'.$count.'</b></li>';
}

$oPage->container->addItem(new ui\PageHero(
    _('Open Source Projects'),
    _('Libraries, tools and applications for AbraFlexi, Pohoda and Debian – all of it on GitHub.'),
    new \Ease\Html\DivTag([
        new \Ease\Html\ATag('https://github.com/VitexSoftware', 'GitHub', ['class' => 'btn btn-glow']),
        new \Ease\Html\ATag('https://git.vitexsoftware.cz/VitexSoftware', 'Gitea', ['class' => 'btn btn-line']),
    ]),
    <<<HTML
<div class="hero-panel">
  <div class="hero-panel-head"><b>{$projectCount} repositories</b><span>GitHub · VitexSoftware</span></div>
  <div class="hero-panel-row"><div class="ic"><i class="fa-solid fa-cube"></i></div><div><b>{$projectCount} {"projects"}</b><span>{"Libraries, tools and applications"}</span></div></div>
  <div class="hero-panel-row"><div class="ic"><i class="fa-solid fa-code"></i></div><div><b>{$languageCount} {"languages"}</b><span>{"From PHP and Python to Shell"}</span></div></div>
  <div class="hero-panel-row"><div class="ic"><i class="fa-solid fa-star"></i></div><div><b>{$formatNumber($totalStars)} {"stars"}</b><span>{"Across public repositories"}</span></div></div>
  <div class="hero-panel-row"><div class="ic"><i class="fa-solid fa-code-fork"></i></div><div><b>{$formatNumber($totalForks)} {"forks"}</b><span>{"Forked by the community"}</span></div></div>
</div>
HTML,
    _('Public repositories on GitHub'),
));

$t = static fn (string $text): string => _($text);

$oPage->container->addItem(<<<HTML
<section class="page-section page-section-lg" id="explore">
  <div class="page-section-head">
    <h2>{$t('Find a project')}</h2>
    <p>{$t('Search by name or topic, or filter the list by programming language.')}</p>
  </div>
  <div class="explore-layout">
    <div class="project-filters">
      <input id="project-search" class="form-control" type="search" placeholder="{$t('Search projects…')}" aria-label="{$t('Search projects')}" oninput="filterProjects()">
      <div class="lang-filter-row" id="lang-filters">{$langButtons}</div>
    </div>
    <div class="language-panel">
      <h3>{$t('Top languages')}</h3>
      <ul class="language-rows">{$topLanguageRows}</ul>
    </div>
  </div>
</section>

<section class="page-section" id="projects">
  <div class="page-section-head">
    <h2>{$t('All projects')}</h2>
    <p><span id="project-count">{$projectCount}</span> {$t('repositories, open source on GitHub.')}</p>
  </div>
  <div class="project-grid" id="project-grid">{$cards}</div>
  <div class="project-more">
    <button class="btn btn-line" type="button" id="project-load-more" onclick="showMoreProjects()">{$t('Show more projects')}</button>
  </div>
</section>

<section class="page-section page-section-lg">
  <div class="page-closing">
    <div>
      <h2>{$t('Built in the open')}</h2>
      <p>{$t('Every library and tool we use is public. Browse the source, open an issue or send a pull request.')}</p>
    </div>
    <div class="page-closing-actions">
      <a class="btn btn-glow" href="kontakt.php">{$t('Start a conversation')}</a>
      <a class="btn btn-line" href="debs.php">{$t('Debian packages')}</a>
    </div>
  </div>
</section>
HTML);

$oPage->addJavaScript(<<<'JS'
var activeLang = '';
var shown = 18;
var step = 18;
window.filterProjects = function() {
    var q = (document.getElementById('project-search').value || '').trim().toLowerCase();
    var filtering = q !== '' || activeLang !== '';
    var cards = Array.prototype.slice.call(document.querySelectorAll('.project-card'));
    var visible = 0;
    cards.forEach(function(card) {
        var match = !filtering || ((!q || (card.dataset.search || '').indexOf(q) !== -1) && (!activeLang || card.dataset.lang === activeLang));
        var show = filtering ? match : (cards.indexOf(card) < shown);
        card.classList.toggle('is-hidden', !show);
        if (show) visible++;
    });
    var more = document.getElementById('project-load-more');
    if (more) more.hidden = filtering || shown >= cards.length;
    var count = document.getElementById('project-count');
    if (count) count.textContent = filtering ? visible : Math.min(shown, cards.length);
};
window.setLang = function(btn) {
    activeLang = btn.dataset.lang || '';
    document.querySelectorAll('#lang-filters button').forEach(function(b) {
        b.classList.toggle('active', b === btn);
    });
    window.filterProjects();
};
window.showMoreProjects = function() {
    shown += step;
    window.filterProjects();
};
window.filterProjects();
JS, null, false);

$oPage->addItem(new ui\PageBottom());
$oPage->draw();
