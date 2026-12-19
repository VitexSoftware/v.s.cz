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
 * VitexSoftware - kontakty.
 *
 * @author     Vitex <vitex@hippy.cz>
 * @copyright  2012 Vitex@hippy.cz (G)
 */

require_once 'includes/VSInit.php';

$t = static fn (string $text): string => _($text);

$oPage->addItem(new ui\PageTop(_('Contact')));
$oPage->container->addItem(new ui\PageHero(
    $t('Contact'),
    $t('Write or call – we will gladly show you what can be automated in your company.'),
    [
        new \Ease\Html\ATag('mailto:info@vitexsoftware.cz', 'info@vitexsoftware.cz', ['class' => 'btn btn-glow']),
        new \Ease\Html\ATag('tel:+420739778202', '+420 739 778 202', ['class' => 'btn btn-line']),
    ],
    '<img src="img/vitex-portrait-900.webp" alt="Vítězslav Dvořák" width="900" height="600" loading="eager">',
    'Vítězslav Dvořák · Vitex Software',
));

$oPage->container->addItem(<<<HTML
<section class="page-section page-section-lg" id="direct">
  <div class="contact-grid">
    <div class="contact-card">
      <div class="contact-person">
        <img src="img/vitex-avatar-240.webp" alt="Vítězslav Dvořák" width="96" height="96">
        <div><b>Vítězslav Dvořák</b><span class="dim">{$t('Programming, integrations and server administration')}</span></div>
      </div>
      <div class="contact-actions">
        <a class="btn btn-glow" href="mailto:info@vitexsoftware.cz"><i class="fa-regular fa-envelope" aria-hidden="true"></i> info@vitexsoftware.cz</a>
        <a class="btn btn-line" href="tel:+420739778202"><i class="fa-solid fa-phone" aria-hidden="true"></i> +420 739 778 202</a>
      </div>
    </div>
    <div class="contact-card">
      <h3>{$t('Billing details')}</h3>
      <dl>
        <dt>{$t('Company')}</dt><dd>Vítězslav Dvořák – Vitex Software</dd>
        <dt>IČO</dt><dd>69438676</dd>
        <dt>DIČ</dt><dd>CZ7808072811</dd>
        <dt>{$t('Bank account')}</dt><dd>2800677051 / 2010</dd>
        <dt>IBAN</dt><dd>CZ95 2010 0000 0028 0067 7051</dd>
      </dl>
    </div>
    <div class="contact-card">
      <h3>{$t('Elsewhere on the web')}</h3>
      <ul class="contact-links">
        <li><a href="https://multiflexi.eu/"><i class="fa-solid fa-rotate" aria-hidden="true"></i> multiflexi.eu</a></li>
        <li><a href="https://github.com/VitexSoftware"><i class="fa-brands fa-github" aria-hidden="true"></i> GitHub</a></li>
        <li><a href="https://www.linkedin.com/in/vitexsoftware"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i> LinkedIn</a></li>
        <li><a rel="me" href="https://f.cz/@vitexsoftware"><i class="fa-brands fa-mastodon" aria-hidden="true"></i> Mastodon</a></li>
      </ul>
    </div>
  </div>
</section>

<section class="page-section" id="help">
  <div class="page-section-head">
    <h2>{$t('What we can help with')}</h2>
    <p>{$t('Four areas for a quick win.')}</p>
  </div>
  <div class="card-grid">
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-rotate" aria-hidden="true"></i></div>
      <h3>{$t('Accounting automation')}</h3>
      <p>{$t('Banks, invoices and reminders on autopilot.')}</p>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-plug" aria-hidden="true"></i></div>
      <h3>{$t('Integrations')}</h3>
      <p>{$t('AbraFlexi, Pohoda, banks and e-mail connected.')}</p>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-server" aria-hidden="true"></i></div>
      <h3>{$t('Servers & hosting')}</h3>
      <p>{$t('Linux servers, backups and monitoring.')}</p>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-brands fa-osi" aria-hidden="true"></i></div>
      <h3>{$t('Open source')}</h3>
      <p>{$t('Libraries and tools on GitHub and Debian.')}</p>
    </article>
  </div>
</section>

<section class="page-section">
  <div class="page-band">
    <h2>{$t('How the first call works')}</h2>
    <p>{$t('No slides. We look at your data and name what to automate first.')}</p>
    <div class="system-grid" style="margin-top: var(--space-lg)">
      <span>{$t('15 min')}</span>
      <span>{$t('Your data')}</span>
      <span>{$t('Online or in person')}</span>
      <span>{$t('No obligation')}</span>
      <span>{$t('Clear next step')}</span>
      <span>{$t('Czech or English')}</span>
      <span>{$t('Remote anywhere')}</span>
      <span>{$t('On-site in Prague')}</span>
    </div>
  </div>
</section>
HTML);

$oPage->container->addItem(<<<HTML
<section class="page-section">
  <div class="page-band">
    <h2>{$t('Start here')}</h2>
    <ul class="page-rows">
      <li><span class="label">{$t('Automation packages and prices')}</span><b><a href="automatizace.php">automatizace.php</a></b></li>
      <li><span class="label">{$t('Open source projects')}</span><b><a href="projects.php">projects.php</a></b></li>
      <li><span class="label">{$t('Debian repository')}</span><b><a href="debs.php">debs.php</a></b></li>
      <li><span class="label">{$t('MultiFlexi')}</span><b><a href="https://multiflexi.eu/">multiflexi.eu</a></b></li>
      <li><span class="label">{$t('MCPRack')}</span><b><a href="mcprack.php">mcprack.php</a></b></li>
    </ul>
  </div>
</section>

<section class="page-section page-section-lg">
  <div class="page-closing">
    <div>
      <h2>{$t('Let us look at your data')}</h2>
      <p>{$t('One automation usually saves more hours per month than it costs for a whole year.')}</p>
    </div>
    <div class="page-closing-actions">
      <a class="btn btn-glow" href="mailto:info@vitexsoftware.cz">{$t('Send an e-mail')}</a>
      <a class="btn btn-line" href="automatizace.php">{$t('See automations')}</a>
    </div>
  </div>
</section>
HTML);

$oPage->addItem(new ui\PageBottom());

$oPage->draw();
