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

$t = static fn (string $text): string => _($text);

$oPage->addItem(new ui\PageTop(_('AbraFlexi')));

$oPage->container->addItem(new ui\PageHero(
    $t('AbraFlexi'),
    $t('Účetní a ekonomický systém pro menší firmy a živnostníky s bohatými možnostmi integrace. Naše nástavby a knihovny ho propojují s bankami, e-mailem i dalšími systémy.'),
    [
        new \Ease\Html\ATag('https://flexibee.eu/', $t('Přejít na AbraFlexi'), ['class' => 'btn btn-glow']),
        new \Ease\Html\ATag('https://github.com/VitexSoftware', 'GitHub', ['class' => 'btn btn-line']),
    ],
    '<img src="img/abra-flexibee-square.png" alt="AbraFlexi" width="339" height="339" loading="eager">',
    'AbraFlexi',
));

$oPage->container->addItem(<<<HTML
<section class="page-section page-section-lg" id="enhancements">
  <div class="page-section-head">
    <h2>{$t('AbraFlexi enhancements')}</h2>
    <p>{$t('Naše vylepšení, integrace a nástroje pro AbraFlexi.')}</p>
  </div>
  <div class="card-grid">
    <article class="info-card">
      <h3><img class="icon-inline" src="img/deb/flexibee-server.png" alt="" width="28" height="28" loading="lazy">{$t('AbraFlexi Server')}</h3>
      <p>{$t('Balíček bez zbytečných grafických knihoven.')}</p>
    </article>
    <article class="info-card">
      <h3><img class="icon-inline" src="img/deb/flexibee-server-backup.png" alt="" width="28" height="28" loading="lazy">{$t('Server Backup')}</h3>
      <p>{$t('Každodenní zálohy účetních dat.')}</p>
    </article>
    <article class="info-card">
      <h3><img class="icon-inline" src="img/deb/monitoring-plugins-flexibee.png" alt="" width="28" height="28" loading="lazy">{$t('Monitoring')}</h3>
      <p>{$t('Senzory stavu AbraFlexi pro Nagios a Icinga.')}</p>
    </article>
    <article class="info-card">
      <h3><img class="icon-inline" src="img/deb/flexibee-digest.png" alt="" width="28" height="28" loading="lazy">{$t('AbraFlexi Digest')}</h3>
      <p>{$t('Přehled stavu firmy denně až měsíčně.')}</p>
    </article>
  </div>
</section>

<section class="page-section" id="tools">
  <div class="page-section-head">
    <h2>{$t('Nástroje a knihovny')}</h2>
    <p>{$t('Co všechno používáme, když s AbraFlexi pracujeme.')}</p>
  </div>
  <div class="card-grid">
    <article class="info-card">
      <h3><img class="icon-inline" src="img/deb/flexibee-testing-tools.png" alt="" width="28" height="28" loading="lazy">{$t('Testing Tools')}</h3>
      <p>{$t('Sada příkazových nástrojů pro testování AbraFlexi.')}</p>
    </article>
    <article class="info-card">
      <h3><img class="icon-inline" src="img/deb/flexplorer.png" alt="" width="28" height="28" loading="lazy">FlexPlorer</h3>
      <p>{$t('Vývojářský editor pro AbraFlexi API postavený na FlexiPeeHP.')}</p>
    </article>
    <article class="info-card">
      <h3><img class="icon-inline" src="img/abra-flexibee-square.png" alt="" width="28" height="28" loading="lazy">ROK</h3>
      <p>{$t('Nástroj pro správný předěl účetních období v AbraFlexi.')}</p>
    </article>
    <article class="info-card">
      <h3><img class="icon-inline" src="img/deb/php-flexibee-reminder.png" alt="" width="28" height="28" loading="lazy">{$t('AbraFlexi Reminder')}</h3>
      <p>{$t('Upomínky zákazníkům s fakturou v PDF a ISDOC.')}</p>
    </article>
  </div>
</section>

<section class="page-section" id="integrations">
  <div class="page-band">
    <h2>{$t('Integrace a utility')}</h2>
    <ul class="page-rows">
      <li><span class="label"><a href="https://github.com/VitexSoftware/php-flexibee-matcher">AbraFlexi Matcher</a></span><b>{$t('Párování faktur')}</b></li>
      <li><span class="label"><a href="https://github.com/VitexSoftware/FlexiProxy">FlexiProXY</a></span><b>{$t('Proxy pro úpravy komunikace')}</b></li>
      <li><span class="label"><a href="https://github.com/Spoje-NET/FlexiPeeHP">FlexiPeeHP</a></span><b>{$t('PHP knihovna pro API')}</b></li>
      <li><span class="label"><a href="clientzone.php">ClientZone</a></span><b>{$t('Klientská zóna')}</b></li>
      <li><span class="label"><a href="automatizace.php">MultiFlexi</a></span><b>{$t('Automatizace a plánování')}</b></li>
    </ul>
  </div>
</section>

<section class="page-section" id="install">
  <div class="page-section-head">
    <h2>{$t('Instalace a zdrojové kódy')}</h2>
    <p>{$t('Balíčky pro Debian a Ubuntu najdete v našem repozitáři, zdrojáky na GitHubu.')}</p>
  </div>
  <div class="install-grid">
    <div class="install-panel">
      <h3>{$t('Rychlá instalace')}</h3>
      <pre><code>apt install flexibee-server</code></pre>
      <p>{$t('Přidejte si náš repozitář a instalujte běžným apt příkazem.')}</p>
    </div>
    <div class="install-panel">
      <h3>{$t('Zdrojové kódy')}</h3>
      <p>{$t('Všechny nástavby a knihovny jsou veřejné na GitHubu pod organizací VitexSoftware.')}</p>
      <div class="cta-row">
        <a class="btn btn-glow" href="https://github.com/VitexSoftware">GitHub</a>
        <a class="btn btn-line" href="debs.php">{$t('Debian Repository')}</a>
      </div>
    </div>
  </div>
</section>

<section class="page-section page-section-lg">
  <div class="page-closing">
    <div>
      <h2>{$t('Chcete propojit AbraFlexi s dalšími systémy?')}</h2>
      <p>{$t('Poradíme, co má smysl automatizovat, a nastavíme to za vás.')}</p>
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
