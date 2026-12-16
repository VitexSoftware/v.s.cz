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

/*
 * Lightweight, working-directory independent bootstrap.
 *
 * Loads the autoloader (development checkout or installed Debian package),
 * defines path constants and reads the configuration file. It does NOT start a
 * session nor build any page, so it is usable from CLI scripts and JSON APIs.
 *
 * The configuration file defaults to /etc/vscz.env and may be overridden with
 * the VSCZ_ENV_FILE environment variable (development and tests).
 */

$vsczAutoloaders = [
    __DIR__.'/../../vendor/autoload.php',        // development checkout (repo/vendor)
    '/usr/lib/vitexsoftware-website/autoload.php', // Debian package
];

foreach ($vsczAutoloaders as $vsczAutoloader) {
    if (is_file($vsczAutoloader)) {
        require_once $vsczAutoloader;

        break;
    }
}

unset($vsczAutoloaders, $vsczAutoloader);

if (!\defined('VSCZ_WEB_ROOT')) {
    /** Directory holding the web scripts (src/ in a checkout, /usr/share/vitexsoftware.cz when installed). */
    \define('VSCZ_WEB_ROOT', \dirname(__DIR__));
}

if (!\defined('VSCZ_LOCALE_DIR')) {
    $vsczDevLocale = \dirname(__DIR__, 2).'/i18n';
    // Look for our catalogue, not just the directory: installed, this path is Debian's /usr/share/i18n.
    \define('VSCZ_LOCALE_DIR', is_file($vsczDevLocale.'/cs_CZ/LC_MESSAGES/vscz.mo') ? $vsczDevLocale : '/usr/share/locale');
    unset($vsczDevLocale);
}

if (!\defined('EASE_APPNAME')) {
    \define('EASE_APPNAME', 'VitexSoftwareWEB');
}

date_default_timezone_set('Europe/Prague');

\Ease\Shared::init([], getenv('VSCZ_ENV_FILE') ?: '/etc/vscz.env');
