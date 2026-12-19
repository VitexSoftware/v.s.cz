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

if (!\is_object($oUser)) {
    exit(_('Cookies required'));
}

$login = $oPage->getRequestValue('login');

if ($login) {
    $oUser = \Ease\Shared::user(new User());

    if ($oUser->tryToLogin($_POST)) {
        $oPage->redirect('newsedit.php');

        exit;
    }
} else {
    $oPage->addStatusMessage(_('Please enter your login and password'));
}

$oPage->addItem(new ui\PageTop(_('Sign in')));

$oPage->container->addItem(new ui\PageHero(
    _('Sign in'),
    _('Sign in to manage articles, documentation and the VitexSoftware website.'),
    null,
    new \Ease\Html\ImgTag('img/keys.svg', _('Password'), ['class' => 'auth-key', 'style' => 'width:100%;max-height:220px;object-fit:contain;']),
    _('Secure access for VitexSoftware editors'),
));

$loginValue = htmlspecialchars((string) $login, \ENT_QUOTES);
$t = static fn (string $text): string => _($text);

$authMarkup = <<<HTML
<section class="page-section page-section-lg">
  <div class="auth-layout">
    <div class="auth-aside">
      <div>
        <h3>{$t('Welcome to VitexSoftware.cz')}</h3>
        <p>{$t('Sign in with your editor account to update news, releases and documentation links.')}</p>
      </div>
      <img src="img/vitexsoftwarelogo.png" alt="VitexSoftware" width="160" height="60" loading="lazy">
    </div>
    <div class="auth-card">
      <h3>{$t('Sign in')}</h3>
      <form name="login" method="POST" action="login.php">
        <div class="mb-3">
          <label for="Username" class="form-label">{$t('Username')}</label>
          <input type="text" name="login" class="form-control" id="Username" value="{$loginValue}" autocomplete="username" required>
        </div>
        <div class="mb-3">
          <label for="Login" class="form-label">{$t('Password')}</label>
          <input type="password" name="password" class="form-control" id="Login" autocomplete="current-password" required>
        </div>
        <button class="btn btn-glow" type="submit">{$t('Sign in')}</button>
      </form>
    </div>
  </div>
</section>

<section class="page-section">
  <div class="page-section-head">
    <h2>{$t('Account help')}</h2>
    <p>{$t('Forgotten password or need editor access? Use the options below.')}</p>
  </div>
  <div class="card-grid-2">
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-key" aria-hidden="true"></i></div>
      <h3>{$t('Password recovery')}</h3>
      <p>{$t('Request a new password for your editor account.')}</p>
      <div class="more"><a href="passwordrecovery.php">{$t('Password recovery')}</a></div>
    </article>
    <article class="info-card">
      <div class="ic"><i class="fa-solid fa-user-plus" aria-hidden="true"></i></div>
      <h3>{$t('Need access?')}</h3>
      <p>{$t('Contact us and we will set up an account for you.')}</p>
      <div class="more"><a href="kontakt.php">{$t('Contact')}</a></div>
    </article>
  </div>
</section>

<section class="page-section">
  <div class="page-closing">
    <div>
      <h2>{$t('A better world starts with good software')}</h2>
      <p>{$t('VitexSoftware builds open source integrations and accounting automation.')}</p>
    </div>
    <div class="page-closing-actions">
      <a class="btn btn-glow" href="index.php">{$t('Home')}</a>
      <a class="btn btn-line" href="projects.php">{$t('Open Source Projects')}</a>
    </div>
  </div>
</section>
HTML;

$oPage->container->addItem($authMarkup);

$oPage->addItem(new ui\PageBottom());

$oPage->draw();
