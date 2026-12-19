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

// ── SEO / Open Graph ────────────────────────────────────────────────────────
$ogTitle = _('MCPRack — brána, katalog a nástroje pro MCP');
$ogDesc = _('Ekosystém MCPRack: samoobslužný katalog MCP serverů, HTTP brána pro AI klienty, synchronizace konfigurací a desítky hotových MCP serverů od Vitex Software.');
$oPage->head->addItem('<meta name="description" content="'.htmlspecialchars($ogDesc).'">');
$oPage->head->addItem('<meta property="og:type" content="website">');
$oPage->head->addItem('<meta property="og:title" content="'.htmlspecialchars($ogTitle).'">');
$oPage->head->addItem('<meta property="og:description" content="'.htmlspecialchars($ogDesc).'">');
$oPage->head->addItem('<meta property="og:url" content="https://vitexsoftware.com/mcprack.php">');
$oPage->head->addItem('<meta property="og:image" content="https://vitexsoftware.com/img/mcprack-social-preview.png">');
$oPage->head->addItem('<meta name="twitter:card" content="summary_large_image">');
$oPage->head->addItem('<meta name="twitter:title" content="'.htmlspecialchars($ogTitle).'">');
$oPage->head->addItem('<meta name="twitter:description" content="'.htmlspecialchars($ogDesc).'">');
$oPage->head->addItem('<meta name="twitter:image" content="https://vitexsoftware.com/img/mcprack-social-preview.png">');

$t = static fn (string $text): string => _($text);
$docs = '/mcprack-doc-'.(0 === strpos((string) \Ease\Locale::$localeUsed, 'cs') ? 'cs' : 'en').'/';
$demo = 'https://mcprack.vitexsoftware.com/login?username=demo&amp;password=demo';

$oPage->addItem(new ui\PageTop(_('MCPRack')));

// ── HERO ─────────────────────────────────────────────────────────────────────
$oPage->container->addItem(new ui\PageHero(
    'MCPRack',
    $t('Jeden katalog MCP serverů, jedna brána pro AI klienty a hotová konfigurace pro každého uživatele.'),
    [
        new \Ease\Html\ATag($demo, $t('Živé demo'), ['class' => 'btn btn-glow']),
        new \Ease\Html\ATag('https://github.com/VitexSoftware/mcprack', 'GitHub', ['class' => 'btn btn-line']),
    ],
    '<img src="img/mcprack-app-icon.svg" alt="MCPRack" width="24" height="24" loading="eager">',
    $t('Katalog, brána a správa přístupu na jednom místě'),
));

// ── EKOSYSTÉM ───────────────────────────────────────────────────────────────
$oPage->container->addItem(<<<HTML
<section class="page-section page-section-lg" id="ekosystem">
  <div class="page-section-head">
    <h2>{$t('Ekosystém')}</h2>
  </div>
  <div class="card-grid">
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-server" aria-hidden="true"></i></div>
      <h3><a href="https://github.com/VitexSoftware/mcprack">mcprack</a></h3>
      <p>{$t('Katalog, HTTP brána a generátor konfigurací.')}</p>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-arrows-rotate" aria-hidden="true"></i></div>
      <h3><a href="https://github.com/VitexSoftware/mcprack-client">mcprack-client</a></h3>
      <p>{$t('Synchronizace konfigurací do klientských nástrojů.')}</p>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-cubes" aria-hidden="true"></i></div>
      <h3><a href="https://github.com/VitexSoftware/mcprack-ansible-collection">Ansible</a></h3>
      <p>{$t('Instalace, konfigurace, uživatelé a katalog.')}</p>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-scale-balanced" aria-hidden="true"></i></div>
      <h3><a href="https://github.com/Spoje-NET/policy-agent">policy-agent</a></h3>
      <p>{$t('Agent na lokálním LLM řízený politikami.')}</p>
    </article>
  </div>
</section>
HTML);

// ── MCP SERVERY ─────────────────────────────────────────────────────────────
$oPage->container->addItem(<<<HTML
<section class="page-section" id="servery">
  <div class="page-section-head">
    <h2>{$t('MCP servery')}</h2>
    <p>{$t('Téměř čtyřicet serverů pro infrastrukturu, firmy i tvorbu.')}</p>
  </div>
  <div class="page-band">
    <ul class="page-rows">
      <li><span class="label">{$t('Infrastruktura')}</span><b>Zabbix, NetBox, LibreNMS, UniFi, Grafana, Graylog, Wazuh, Snipe-IT, ISPConfig, Subreg</b></li>
      <li><span class="label">{$t('Komunikace')}</span><b>{$t('E-mail (IMAP/SMTP)')}, {$t('Datové schránky')}, Google Workspace, GroupOffice, Nextcloud, Redmine</b></li>
      <li><span class="label">{$t('Ekonomika a obchod')}</span><b>AbraFlexi, Pohoda, Raynet, Magento, {$t('ČNB kurzy')}</b></li>
      <li><span class="label">{$t('Sociální sítě')}</span><b>Facebook, Mastodon, X/Twitter, Patreon</b></li>
      <li><span class="label">{$t('Nástroje a tvorba')}</span><b>{$t('Souborový systém')}, WebDriver, ADB, Ollama, InvokeAI, Blender, WakaTime, Mathematica</b></li>
      <li><span class="label">{$t('Znalosti a právo')}</span><b>Graphiti, Judr, Relate</b></li>
    </ul>
  </div>
</section>
HTML);

// ── KATALOG ────────────────────────────────────────────────────────────────
$oPage->container->addItem(<<<HTML
<section class="page-section" id="katalog">
  <div class="page-section-head">
    <h2>{$t('Jeden katalog, jedna konfigurace')}</h2>
    <p>{$t('Administrátor zaregistruje server jednou. Uživatel si vybere, co potřebuje, a stáhne hotovou konfiguraci.')}</p>
  </div>
  <figure class="page-figure">
    <img src="img/mcprack-catalog-screenshot.png" alt="{$t('Katalog MCP serverů v MCPRack')}" width="1187" height="1130" loading="lazy">
    <figcaption>{$t('Katalog MCP serverů v MCPRack')}</figcaption>
  </figure>
</section>
HTML);

// ── KLIENTI ────────────────────────────────────────────────────────────────
$oPage->container->addItem(<<<HTML
<section class="page-section" id="klienti">
  <div class="page-section-head">
    <h2>{$t('Klienti')}</h2>
    <p>{$t('Konfiguraci vygenerujete pro svůj nástroj nebo ji necháte průběžně synchronizovat.')}</p>
  </div>
  <div class="system-grid">
    <span>Claude Desktop</span>
    <span>Claude Code</span>
    <span>Cline</span>
    <span>Cursor</span>
    <span>VS Code / Copilot</span>
    <span>Mistral Vibe</span>
    <span>Hermes</span>
    <span>{$t('další MCP klienti')}</span>
  </div>
</section>
HTML);

// ── INSTALACE ──────────────────────────────────────────────────────────────
$oPage->container->addItem(<<<HTML
<section class="page-section page-section-lg" id="instalace">
  <div class="page-section-head">
    <h2>{$t('Instalace a dokumentace')}</h2>
  </div>
  <div class="install-grid">
    <div class="install-panel">
      <h3>{$t('Z repozitáře')}</h3>
      <pre><code>apt install mcprack</code></pre>
      <p>{$t('Balíček pro Debian a Ubuntu najdete v našem repozitáři.')}</p>
      <div class="cta-row">
        <a class="btn btn-line" href="debs.php">Debian Repository</a>
      </div>
    </div>
    <div class="install-panel">
      <h3>{$t('Vyzkoušejte a čtěte dál')}</h3>
      <p>{$t('Demo běží veřejně, dokumentace je v češtině i angličtině.')}</p>
      <div class="cta-row">
        <a class="btn btn-glow" href="{$demo}">{$t('Živé demo')}</a>
        <a class="btn btn-line" href="{$docs}">{$t('Dokumentace')}</a>
        <a class="btn btn-line" href="https://github.com/VitexSoftware/mcprack">GitHub</a>
      </div>
    </div>
  </div>
</section>
HTML);

// ── ZÁVĚREČNÉ CTA ────────────────────────────────────────────────────────────
$oPage->container->addItem(<<<HTML
<section class="page-section page-section-lg">
  <div class="page-closing">
    <div>
      <h2>{$t('Chcete MCPRack u sebe?')}</h2>
      <p>{$t('Nasadíme katalog, bránu i synchronizaci klientů. Ozvěte se a projdeme to na vašich serverech.')}</p>
    </div>
    <div class="page-closing-actions">
      <a class="btn btn-glow" href="kontakt.php">{$t('Nezávazně poptat')}</a>
      <a class="btn btn-line" href="automatizace.php">{$t('Automatizace')}</a>
    </div>
  </div>
</section>
HTML);

$oPage->addItem(new ui\PageBottom());

$oPage->draw();
