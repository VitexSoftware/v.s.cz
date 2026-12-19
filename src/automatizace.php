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

/*
 * ── CENÍK (uprav zde) ────────────────────────────────────────────────────────
 * Ceny bez DPH (VitexSoftware = neplátce → ceny jsou finální). CZK.
 */
$balicky = [
    [
        'nazev' => _('Start'),
        'pro' => _('vyzkoušet 1 automatizaci'),
        'setup' => '2 900',
        'mesic' => '290',
        'zvyraznit' => false,
        'featury' => [
            _('1 automatizace'), _('hostování v ceně'), _('aktualizace nástroje'),
        ],
    ],
    [
        'nazev' => _('Provoz'),
        'pro' => _('běžná firma na AbraFlexi'),
        'setup' => '4 900',
        'mesic' => '690',
        'zvyraznit' => true,
        'featury' => [
            _('2–3 automatizace'), _('hostování + monitoring'), _('přednostní podpora'),
        ],
    ],
    [
        'nazev' => _('Na klíč'),
        'pro' => _('složitější provoz'),
        'setup' => _('od').' 9 900',
        'mesic' => _('od').' 1 490',
        'zvyraznit' => false,
        'featury' => [
            _('neomezeně automatizací'), _('úpravy na míru'), _('prioritní SLA'),
        ],
    ],
];

// ── SEO / Open Graph (náhled při sdílení na sociálních sítích) ────────────────
$ogTitle = _('Automatizace účetnictví na klíč — VitexSoftware');
$ogDesc = _('Automatizace AbraFlexi i Pohody: import bankovních výpisů a párování plateb, přijaté faktury z e-mailu, rozesílání dokladů, digest stavu firmy. 78 hotových automatizací — nastavím a provozuji za vás.');
$oPage->head->addItem('<meta name="description" content="'.htmlspecialchars($ogDesc).'">');
$oPage->head->addItem('<meta property="og:type" content="website">');
$oPage->head->addItem('<meta property="og:title" content="'.htmlspecialchars($ogTitle).'">');
$oPage->head->addItem('<meta property="og:description" content="'.htmlspecialchars($ogDesc).'">');
$oPage->head->addItem('<meta property="og:url" content="https://vitexsoftware.cz/automatizace.php">');
$oPage->head->addItem('<meta property="og:image" content="https://vitexsoftware.cz/img/magnetic-nymph-vitexsoftware.png">');
$oPage->head->addItem('<meta name="twitter:card" content="summary_large_image">');
$oPage->head->addItem('<meta name="twitter:title" content="'.htmlspecialchars($ogTitle).'">');
$oPage->head->addItem('<meta name="twitter:description" content="'.htmlspecialchars($ogDesc).'">');
$oPage->head->addItem('<meta name="twitter:image" content="https://vitexsoftware.cz/img/magnetic-nymph-vitexsoftware.png">');

$t = static fn (string $text): string => _($text);

$oPage->addItem(new ui\PageTop(_('Automatizace na klíč — Vitex Software')));

// ── HERO ─────────────────────────────────────────────────────────────────────
$oPage->container->addItem(new ui\PageHero(
    $t('Automatizace účetnictví na klíč'),
    $t('Přestaňte dělat ručně to, co zvládne stroj. Nastavím to a provozuji za vás — vy jen koukáte na výsledek.'),
    [
        new \Ease\Html\ATag('kontakt.php', $t('Nezávazně poptat'), ['class' => 'btn btn-glow']),
        new \Ease\Html\ATag('https://multiflexi.eu/', 'MultiFlexi.eu', ['class' => 'btn btn-line']),
    ],
    '<img src="img/magnetic-nymph-vitexsoftware.png" alt="MultiFlexi automatizace" width="1266" height="549" loading="eager">',
    $t('78 hotových automatizací nad AbraFlexi a Pohodou'),
));

$oPage->container->addItem(<<<HTML
<section class="page-section page-section-lg" id="capabilities">
  <div class="page-section-head">
    <h2>{$t('Co to umí')}</h2>
    <p>{$t('Čtyři oblasti, kde automatizace ušetří nejvíc ruční práce.')}</p>
  </div>
  <div class="card-grid">
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-building-columns" aria-hidden="true"></i></div>
      <h3>{$t('Banka → účetnictví')}</h3>
      <ul>
        <li>{$t('Výpisy: Fio, Raiffeisen, ČS, Revolut')}</li>
        <li>{$t('Import do AbraFlexi i Pohody')}</li>
        <li>{$t('Párování plateb dle VS')}</li>
      </ul>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-file-invoice" aria-hidden="true"></i></div>
      <h3>{$t('AbraFlexi automatizace')}</h3>
      <ul>
        <li>{$t('Denní digest stavu firmy')}</li>
        <li>{$t('Faktury z e-mailu')}</li>
        <li>{$t('Upomínky a opakovaná fakturace')}</li>
      </ul>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-book" aria-hidden="true"></i></div>
      <h3>{$t('Pohoda automatizace')}</h3>
      <ul>
        <li>{$t('Digesty a přehledy stavu')}</li>
        <li>{$t('Transakční reporty')}</li>
        <li>{$t('Import bankovních výpisů')}</li>
      </ul>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-plug" aria-hidden="true"></i></div>
      <h3>{$t('Další integrace')}</h3>
      <ul>
        <li>{$t('Office 365 a SharePoint')}</li>
        <li>{$t('Subreg, Discomp, Realpad')}</li>
        <li>{$t('Zabbix, Mailkit, IPEX')}</li>
      </ul>
    </article>
  </div>
</section>

<section class="page-section" id="systems">
  <div class="page-section-head">
    <h2>{$t('Podporované systémy')}</h2>
    <p>{$t('Přístupy spravuje MultiFlexi bezpečně na jednom místě.')}</p>
  </div>
  <div class="system-grid">
    <span>AbraFlexi</span>
    <span>Stormware Pohoda</span>
    <span>Fio Bank</span>
    <span>Raiffeisen Bank</span>
    <span>IPEX</span>
    <span>Subreg</span>
    <span>Discomp</span>
    <span>Realpad</span>
    <span>Office 365</span>
    <span>SQL Server</span>
    <span>{$t('databáze (PDO)')}</span>
    <span>SMTP mail</span>
    <span>VaultWarden</span>
    <span>.env</span>
    <span>Probe</span>
    <span>MultiFlexi</span>
  </div>
</section>
HTML);

$cenikCards = '';

foreach ($balicky as $b) {
    $features = '';

    foreach ($b['featury'] as $feature) {
        $features .= '<li>'.htmlspecialchars((string) $feature).'</li>';
    }

    $badge = $b['zvyraznit'] ? '<span class="tag">'.htmlspecialchars($t('nejoblíbenější')).'</span>' : '';

    $cenikCards .= '<article class="info-card">'.$badge
        .'<h3>'.htmlspecialchars((string) $b['nazev']).'</h3>'
        .'<p>'.htmlspecialchars((string) $b['pro']).'</p>'
        .'<p style="font-size: var(--text-xl); font-weight: 600; color: var(--color-ink); margin: 0">'.htmlspecialchars((string) $b['mesic']).' Kč <small style="font-size: var(--text-sm); font-weight: 400">/ '.htmlspecialchars($t('měsíčně')).'</small></p>'
        .'<p>'.htmlspecialchars($t('nastavení')).' <strong>'.htmlspecialchars((string) $b['setup']).' Kč</strong> '.htmlspecialchars($t('jednorázově')).'</p>'
        .'<ul>'.$features.'</ul>'
        .'<div class="more"><a href="kontakt.php">'.htmlspecialchars($t('Mám zájem')).'</a></div>'
        .'</article>';
}

$oPage->container->addItem(<<<HTML
<section class="page-section" id="pricing">
  <div class="page-section-head">
    <h2>{$t('Ceník')}</h2>
    <p>{$t('Roční platba předem = 2 měsíce zdarma. Ceny jsou finální.')}</p>
  </div>
  <div class="card-grid-3">
    {$cenikCards}
  </div>
</section>

<section class="page-section" id="how">
  <div class="page-section-head">
    <h2>{$t('Jak to probíhá')}</h2>
    <p>{$t('Od prvního hovoru k běžící automatizaci ve třech krocích.')}</p>
  </div>
  <div class="card-grid-3">
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-clock" aria-hidden="true"></i></div>
      <h3>{$t('15 minut')}</h3>
      <p>{$t('Ukážeme, co se dá automatizovat. Nezávazně.')}</p>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-plug-circle-check" aria-hidden="true"></i></div>
      <h3>{$t('Propojíme a nastavíme')}</h3>
      <p>{$t('Přístupy uložíme do MultiFlexi a spustíme.')}</p>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-tower-broadcast" aria-hidden="true"></i></div>
      <h3>{$t('Běží a dohlížíme')}</h3>
      <p>{$t('Monitoring ohlásí problém včas.')}</p>
    </article>
  </div>
</section>

<section class="page-section page-section-lg">
  <div class="page-closing">
    <div>
      <h2>{$t('Ušetřete si ruční práci')}</h2>
      <p>{$t('Jedna automatizace obvykle ušetří víc hodin měsíčně, než stojí za rok. Ozvěte se, 15 minut vám to ukážu na vašich datech.')}</p>
    </div>
    <div class="page-closing-actions">
      <a class="btn btn-glow" href="kontakt.php">{$t('Nezávazně poptat')}</a>
      <a class="btn btn-line" href="cenik.php">{$t('Ceník')}</a>
    </div>
  </div>
</section>
HTML);

$oPage->addItem(new ui\PageBottom());

$oPage->draw();
