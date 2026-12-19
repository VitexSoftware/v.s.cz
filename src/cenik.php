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

$oPage->addItem(new ui\PageTop(_('Services & rates')));

$oPage->container->addItem(new ui\PageHero(
    $t('Services & rates'),
    $t('Remote and on-site programming, administration and automation – clear hourly, daily or monthly rates.'),
    [
        new \Ease\Html\ATag('kontakt.php', $t('Ask for a quote'), ['class' => 'btn btn-glow']),
        new \Ease\Html\ATag('automatizace.php', $t('Automation packages'), ['class' => 'btn btn-line']),
    ],
    '<img src="img/graf-timecost.png" alt="Time saved by automation" width="530" height="408" loading="eager">',
    $t('One automation usually pays for itself within a month'),
));

$oPage->container->addItem(<<<HTML
<section class="page-section page-section-lg" id="rates">
  <div class="page-section-head">
    <h2>{$t('Programming & administration')}</h2>
    <p>{$t('Remote from our office or on-site at yours.')}</p>
  </div>
  <div class="card-grid-2">
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-laptop-code" aria-hidden="true"></i></div>
      <h3>{$t('Remote')}</h3>
      <ul>
        <li>{$t('Hourly')} – 400 CZK</li>
        <li>{$t('Daily')} – 2 000 CZK</li>
        <li>{$t('Monthly')} – 30 000 CZK</li>
      </ul>
      <div class="more"><a href="kontakt.php">{$t('Start a conversation')}</a></div>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-building-user" aria-hidden="true"></i></div>
      <h3>{$t('On-site')}</h3>
      <ul>
        <li>{$t('Hourly')} – 500 CZK</li>
        <li>{$t('Daily')} – 3 000 CZK</li>
        <li>{$t('Monthly')} – 45 000 CZK</li>
      </ul>
      <div class="more"><a href="kontakt.php">{$t('Book a visit')}</a></div>
    </article>
  </div>
</section>

<section class="page-section" id="automation">
  <div class="page-section-head">
    <h2>{$t('Automation packages')}</h2>
    <p>{$t('Prices in CZK.')}</p>
  </div>
  <div class="card-grid-3">
    <article class="info-card">
      <h3>{$t('Start')}</h3>
      <p><strong>290 CZK</strong> / {$t('month')} · {$t('setup 2 900 CZK')}</p>
      <ul>
        <li>{$t('One automation')}</li>
        <li>{$t('Hosting included')}</li>
        <li>{$t('Tool updates')}</li>
      </ul>
      <div class="more"><a href="automatizace.php">{$t('Packages')}</a></div>
    </article>
    <article class="info-card">
      <h3>{$t('Operation')}</h3>
      <p><strong>690 CZK</strong> / {$t('month')} · {$t('setup 4 900 CZK')}</p>
      <ul>
        <li>{$t('2–3 automations')}</li>
        <li>{$t('Hosting + monitoring')}</li>
        <li>{$t('Priority support')}</li>
      </ul>
      <div class="more"><a href="automatizace.php">{$t('Packages')}</a></div>
    </article>
    <article class="info-card">
      <h3>{$t('Turnkey')}</h3>
      <p><strong>{$t('from')} 1 490 CZK</strong> / {$t('month')}</p>
      <ul>
        <li>{$t('Unlimited automations')}</li>
        <li>{$t('Custom changes')}</li>
        <li>{$t('Priority SLA')}</li>
      </ul>
      <div class="more"><a href="kontakt.php">{$t('Proposal')}</a></div>
    </article>
  </div>
</section>

<section class="page-section">
  <div class="page-section-head">
    <h2>{$t('What you can expect')}</h2>
    <p>{$t('Same care, big or small.')}</p>
  </div>
  <div class="card-grid" id="features-grid">
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-laptop-code" aria-hidden="true"></i></div>
      <h3>{$t('Quick start')}</h3>
      <p>{$t('A small fix or script done within a day.')}</p>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-plug" aria-hidden="true"></i></div>
      <h3>{$t('System integration')}</h3>
      <p>{$t('AbraFlexi, Pohoda, banks and e-mail.')}</p>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-server" aria-hidden="true"></i></div>
      <h3>{$t('Servers & backups')}</h3>
      <p>{$t('Installation, backups and monitoring.')}</p>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-brands fa-github" aria-hidden="true"></i></div>
      <h3>{$t('Open source')}</h3>
      <p>{$t('Libraries and tools public on GitHub.')}</p>
    </article>
  </div>
</section>

<section class="page-section">
  <div class="page-band">
    <h2>{$t('Good to know')}</h2>
    <ul class="page-rows">
      <li><span class="label">{$t('Prices')}</span><b>{$t('Final, we are not VAT payers')}</b></li>
      <li><span class="label">{$t('Invoicing')}</span><b>{$t('Monthly, Czech koruna')}</b></li>
      <li><span class="label">{$t('Annual payment')}</span><b>{$t('2 months of operation free')}</b></li>
      <li><span class="label">{$t('Source code')}</span><b>{$t('Open on GitHub')}</b></li>
    </ul>
  </div>
</section>

<section class="page-section page-section-lg">
  <div class="page-closing">
    <div>
      <h2>{$t('Tell us what takes too long')}</h2>
      <p>{$t('A fifteen-minute call is enough to find out what can be automated first.')}</p>
    </div>
    <div class="page-closing-actions">
      <a class="btn btn-glow" href="kontakt.php">{$t('Contact us')}</a>
      <a class="btn btn-line" href="projects.php">{$t('Projects')}</a>
    </div>
  </div>
</section>
HTML);

$oPage->addItem(new ui\PageBottom());

$oPage->draw();
