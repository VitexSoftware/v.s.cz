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
$ogTitle = _('AbraFlexi ClientZone — klientská zóna pro AbraFlexi');
$ogDesc = _('Webová klientská zóna napojená na AbraFlexi. Zákazníci si prohlížejí ceník, objednávají služby, sledují faktury a spravují kontaktní údaje — bez přímého přístupu do účetnictví.');
$oPage->head->addItem('<meta name="description" content="'.htmlspecialchars($ogDesc).'">');
$oPage->head->addItem('<meta property="og:type" content="website">');
$oPage->head->addItem('<meta property="og:title" content="'.htmlspecialchars($ogTitle).'">');
$oPage->head->addItem('<meta property="og:description" content="'.htmlspecialchars($ogDesc).'">');
$oPage->head->addItem('<meta property="og:url" content="https://vitexsoftware.com/clientzone.php">');
$oPage->head->addItem('<meta name="twitter:card" content="summary">');
$oPage->head->addItem('<meta name="twitter:title" content="'.htmlspecialchars($ogTitle).'">');
$oPage->head->addItem('<meta name="twitter:description" content="'.htmlspecialchars($ogDesc).'">');

$t = static fn (string $text): string => _($text);

$oPage->addItem(new ui\PageTop(_('AbraFlexi ClientZone — Vitex Software')));

$oPage->container->addItem(new ui\PageHero(
    $t('AbraFlexi ClientZone'),
    $t('Klientská zóna napojená na AbraFlexi. Zákazníci si prohlížejí ceník, objednávají služby, spravují kontaktní údaje a pracují s fakturami a objednávkami — bez přímého přístupu do AbraFlexi.'),
    [
        new \Ease\Html\ATag('https://shop.vitexsoftware.com/', $t('Otevřít živou ukázku'), ['class' => 'btn btn-glow']),
        new \Ease\Html\ATag('https://github.com/VitexSoftware/AbraFlexi-ClientZone', $t('Zobrazit na GitHubu'), ['class' => 'btn btn-line']),
    ],
    '<img src="img/clientzone.svg" alt="AbraFlexi ClientZone" loading="eager">',
    'AbraFlexi ClientZone',
));

$oPage->container->addItem(<<<HTML
<section class="page-section page-section-lg" id="features">
  <div class="page-section-head">
    <h2>{$t('Co to umí')}</h2>
    <p>{$t('Vše, co zákazník potřebuje, na jednom místě a bez přístupu do účetnictví.')}</p>
  </div>
  <div class="card-grid">
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i></div>
      <h3>{$t('Ceník a objednávky')}</h3>
      <p>{$t('Položky označené ESHOP a AKTIVNI nabízí administrátor.')}</p>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-gauge-high" aria-hidden="true"></i></div>
      <h3>{$t('Dashboard')}</h3>
      <p>{$t('Souhrn obchodního vztahu, celková útrata a neuhrazené faktury.')}</p>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-file-invoice" aria-hidden="true"></i></div>
      <h3>{$t('Doklady')}</h3>
      <p>{$t('Historie objednávek a faktur, PDF, ISDOC a odeslání e-mailem.')}</p>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></div>
      <h3>{$t('Účet a GDPR')}</h3>
      <p>{$t('Registrace, přihlášení, obnova hesla a správa kontaktních údajů.')}</p>
    </article>
  </div>
</section>

<section class="page-section" id="modules">
  <div class="page-section-head">
    <h2>{$t('Moduly pro objednávky')}</h2>
    <p>{$t('Objednávky rozšíří moduly ve složce orderplugins.')}</p>
  </div>
  <div class="card-grid-3">
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-puzzle-piece" aria-hidden="true"></i></div>
      <h3>{$t('Order pluginy')}</h3>
      <p>{$t('Volitelné parametry objednávky.')}</p>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-phone-volume" aria-hidden="true"></i></div>
      <h3>{$t('Kredit pro VoIP')}</h3>
      <p>{$t('Dobíjení hlasového kreditu.')}</p>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-globe" aria-hidden="true"></i></div>
      <h3>{$t('Doménové kredity')}</h3>
      <p>{$t('Nákup doménových kreditů.')}</p>
    </article>
  </div>
</section>

<section class="page-section" id="install">
  <div class="page-section-head">
    <h2>{$t('Instalace')}</h2>
    <p>{$t('Balíček je k dispozici pro Debian a Ubuntu z repozitáře Vitex Software.')}</p>
  </div>
  <div class="install-grid">
    <div class="install-panel">
      <h3>{$t('Nainstalujte balíček')}</h3>
      <pre><code>apt install abraflexiclientzone</code></pre>
      <p>{$t('Repozitář přidejte jedním příkazem, postup najdete na stránce Debian Repository.')}</p>
    </div>
    <div class="install-panel">
      <h3>{$t('Vyzkoušejte a prohlédněte kód')}</h3>
      <p>{$t('Živá ukázka běží na shop.vitexsoftware.com. Zdrojové kódy jsou veřejné na GitHubu.')}</p>
      <div class="cta-row">
        <a class="btn btn-glow" href="https://shop.vitexsoftware.com/">{$t('Otevřít ukázku')}</a>
        <a class="btn btn-line" href="https://github.com/VitexSoftware/AbraFlexi-ClientZone">GitHub</a>
      </div>
    </div>
  </div>
</section>

<section class="page-section">
  <div class="page-section-head">
    <h2>{$t('Co získáte')}</h2>
    <p>{$t('Klientská zóna pokrývá celý vztah se zákazníkem.')}</p>
  </div>
  <div class="system-grid">
    <span>{$t('Ceník')}</span>
    <span>{$t('Objednávky')}</span>
    <span>{$t('Faktury')}</span>
    <span>{$t('PDF a ISDOC')}</span>
    <span>{$t('Dashboard')}</span>
    <span>{$t('GDPR')}</span>
    <span>{$t('Registrace')}</span>
    <span>{$t('Moduly')}</span>
  </div>
</section>

<section class="page-section page-section-lg">
  <div class="page-closing">
    <div>
      <h2>{$t('Chcete klientskou zónu u sebe?')}</h2>
      <p>{$t('Nasazení na míru, napojení na vaši AbraFlexi a nastavení ceníku zajistíme.')}</p>
    </div>
    <div class="page-closing-actions">
      <a class="btn btn-glow" href="kontakt.php">{$t('Nezávazně poptat')}</a>
      <a class="btn btn-line" href="projects.php">{$t('Další projekty')}</a>
    </div>
  </div>
</section>
HTML);

$oPage->addItem(new ui\PageBottom());

$oPage->draw();
