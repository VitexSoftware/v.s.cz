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
 * VitexSoftware - titulní strana.
 *
 * @author     Vitex <vitex@hippy.cz>
 * @copyright  2012-2023 Vitex@hippy.cz (G)
 */
require_once 'includes/VSInit.php';

// echo _('');

$oPage->addItem(new ui\PageTop(_('Vitex Software')));

$appMenu = new ui\MainPageMenu();
$libMenu = new ui\MainPageMenu();
$utilsMenu = new ui\MainPageMenu();
$multiflexiMenu = new ui\MainPageMenu();

// $mainPageMenu->addMenuItem('img/deb-package.png', _('Repozitář'), 'repos.php',
//    _('Repozitář balíčků pro Debian & Ubuntu'));

$libMenu->addLibraryItem('https://github.com/Spoje-NET/php-flexibee', _('PHP AbraFlexi'), _('AbraFlexi client library'), null, 'spojenet/flexibee');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/php-vitexsoftware-rbczpremiumapi', _('PHP RBczPremiumAPI'), _('Raiffeisenbank Premium API client library'), null, 'vitexsoftware/rbczpremiumapi');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/PHP-Pohoda-Connector', _('PHPmServer'), _('client library for Sormware\'s Pohoda mServer'), 'img/phpmserver.svg', 'vitexsoftware/pohoda-connector');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/php-flexibee-bricks', _('AbraFlexi Bricks'), _('Addons for AbraFlexi PHP apps'));
$libMenu->addLibraryItem('https://github.com/VitexSoftware/php-ease-twbootstrap4-widgets', _('TWB5 AbraFlexi widgets'), _('Twitter Bootstrap 4 Widgets for Ease Framework'), 'img/deb/php-ease-bootstrap4-widgets.svg', 'vitexsoftware/ease-twbootstrap4-widgets');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/ease-core', _('Ease Core'), _('Core of Framework for easy writing of PHP applications'));
$libMenu->addLibraryItem('https://github.com/VitexSoftware/ease-html', _('Ease HTML'), _('HTML 5 Tags for Ease Framework'));
$libMenu->addLibraryItem('https://github.com/Spoje-NET/PHP-Realpad-Takeout', _('RealPad Takeout'), _('Realpad document exporter'), 'img/realpad-takeout.svg', 'spojenet/realpad-takeout');

$libMenu->addLibraryItem('https://github.com/VitexSoftware/ease-twbootstrap4', _('Ease TWBootstrap4'), _('Twitter Bootstrap 4 support for Ease Framework'), null, 'vitexsoftware/ease-twbootstrap4');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/php-ease-twbootstrap5', _('Ease TWBootstrap5'), _('Twitter Bootstrap 5 support for Ease Framework'), null, 'vitexsoftware/ease-twbootstrap5');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/php-ease-fluentpdo', _('Ease FluentPDO'), _('FluentPDO support for Ease Framework'), null, 'vitexsoftware/ease-fluentpdo');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/php-ease-twbootstrap-widgets-flexibee', _('TWB3 AbraFlexi widgets'), _('Several Bootstrap3 Widgets for AbraFlexi'), null, 'vitexsoftware/ease-twbootstrap-widgets-flexibee');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/php-ease-twbootstrap4-widgets-flexibee', _('TWB5 AbraFlexi widgets'), _('Several Bootstrap4 Widgets for AbraFlexi'), null, 'vitexsoftware/ease-twbootstrap4-widgets-flexibee');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/php-flexibee-datatables', _('AbraFlexi datables'), _('Show AbraFlexi data in Datatables widget'), 'img/php-flexibee-datatables.png', 'vitexsoftware/php-datatables-abraflexi');
$libMenu->addLibraryItem('https://github.com/Spoje-NET/ipex-b2b', _('IPEX B2B'), _('Library for interaction with restapi.ipex.cz'), 'img/ipex-b2b-logo.png', 'spojenet/ipexb2b');
$libMenu->addLibraryItem('https://github.com/Spoje-NET/php-subreg', _('php-Subreg'), _('Easy interaction with subreg.cz'), 'img/php-subreg-logo.png', 'spojenet/subreg');
$libMenu->addLibraryItem('https://github.com/Spoje-NET/PohodaSQL', _('PohodaSQL'), _('PHP Library for Pohoda SQL Tables access '), 'img/pohodaSQL.svg', 'spojenet/pohoda-sql');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/php-ease-twbootstrap-widgets', _('TWB3 Widgets'), _('Twitter Bootstrap 3 Widgets for Ease Framework'), null, 'vitexsoftware/ease-twbootstrap-widgets');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/ease-twbootstrap', _('Ease Twbootstrap'), _('Twitter Bootstrap 3 support for Ease Framework'), null, 'vitexsoftware/ease-twbootstrap');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/php-abraflexi-bricks', _('AbraFlexi Bricks'), _('Additional classes for php-abraflexi'), null, 'vitexsoftware/abraflexi-bricks');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/php-ease-bricks', _('Ease Bricks'), _('Extending classes and widgets for EasePHP'), null, 'vitexsoftware/ease-bricks');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/mbank', _('mBank'), _('Library for accessing mBank transaction service'), null, 'vitexsoftware/mbank');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/php-primaERP', _('primaERP'), _('PHP Library for ABRA primaERP'), null, 'vitexsoftware/primaerp');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/python-abraflexi', _('Python AbraFlexi'), _('Python library for AbraFlexi REST API'), 'img/python.svg', 'abraflexi', 'pypi');
$libMenu->addLibraryItem('https://github.com/VitexSoftware/python-multiflexi', _('Python MultiFlexi'), _('MultiFlexi API client for Python'), 'img/python.svg', 'multiflexi', 'pypi');

$appMenu->addMenuItem(
    _('MultiFlexi'),
    'https://github.com/VitexSoftware/MultiFlexi',
    'img/multiflexi.svg',
    _('Run various tools on top of AbraFlexi and Stormware Pohoda '),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/multiflexi/composer.json')),
    [],
    'multiflexi',
);

$appMenu->addMenuItem(
    _('mcprack'),
    'deb.php?package=mcprack',
    'img/mcprack.svg',
    _('MCP Self-Service Server Catalog & Config Generator'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/mcprack/composer.json', 'mcprack')),
);

$appMenu->addMenuItem(
    _('ClientZone'),
    'clientzone.php',
    'img/clientzone.svg',
    _('Customer self-service portal for AbraFlexi'),
);

$appMenu->addMenuItem(
    _('Repository'),
    'https://repo.vitexsoftware.com',
    'img/deb-package.png',
    _('Debian & Ubuntu package repository'),
);

$appMenu->addMenuItem(
    _('Thermoservice'),
    'https://github.com/VitexSoftware/thermoservice',
    'img/python.svg',
    _('Temperature sharing service for DS18B20'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/thermoservice/composer.json', 'thermoservice')),
    [],
    'thermoservice',
    'https://thermoservice.vitexsoftware.com/',
);

$appMenu->addMenuItem(
    _('AbraFlexi Digest'),
    'deb.php?package=abraflexi-digest',
    'img/abraflexi-digest.svg',
    _('FlexiBee company status digest every day, week, month or year'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-digest/composer.json')),
);

$appMenu->addMenuItem(
    _('Debs To SQL'),
    'deb.php?package=debs2sql',
    'img/debs2sql.svg',
    _('Index Debian package repository into SQL'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/debs2sql/composer.json')),
);

$appMenu->addMenuItem(
    _('Flexplorer'),
    'https://github.com/VitexSoftware/Flexplorer',
    'img/flexplorer.svg',
    _('Developer tool for AbraFlexi API JSON/XML'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/flexplorer/composer.json')),
    [],
    'flexplorer',
);

$appMenu->addMenuItem(
    _('Pohoda Digest'),
    'deb.php?package=pohoda-digest',
    'img/phpmserver.svg',
    _('Analytical digest generator for Stormware Pohoda'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/pohoda-digest/composer.json')),
);

$utilsMenu->addMenuItem(
    _('Jasper Compiler'),
    'https://github.com/VitexSoftware/jaspercompiler',
    'img/jaspercompiler.svg',
    _('Commandline Jasper compiler with AbraFlexi custom reports support'),
    new \Ease\TWB5\Badge(sprintf(_('Current version %s'), '0.4')),
);

$utilsMenu->addMenuItem(
    _('AbraFlexi Report Tools'),
    'https://github.com/VitexSoftware/AbraFlexi-Report-Tools',
    'img/abraflexi-report-tools.svg',
    _('Commandline tools related to AbraFlexi custom reports '),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-report-tools/composer.json')),
);

$utilsMenu->addMenuItem(
    _('AbraFlexi Tools'),
    'deb.php?package=abraflexi-tools',
    'img/abraflexitools.svg',
    _('Set of commandline tools related to testing AbraFlexi functionality'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-tools/composer.json')),
);

$utilsMenu->addMenuItem(
    _('AbraFlexi Raiffeisen Bank'),
    'deb.php?package=abraflexi-raiffeisenbank',
    'img/abraflexi-raiffeisenbank.svg',
    _('Raiffeisen Bank Transaction / Statement puller for AbraFlexi'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-raiffeisenbank/composer.json')),
);

$utilsMenu->addMenuItem(
    _('AbraFlexi Revolut Bank'),
    'https://github.com/VitexSoftware/AbraFlexi-Revolut',
    'img/abraflexi-revolut.svg',
    _('Revolut Bank Statement importer for AbraFlexi'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-revolut/composer.json')),
);

$utilsMenu->addMenuItem(
    _('AbraFlexi Matcher'),
    'deb.php?package=abraflexi-matcher',
    'img/abraflexi-matcher.svg',
    _('Match Invoices'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-matcher/composer.json')),
);

$utilsMenu->addMenuItem(
    _('AbraFlexi Reminder'),
    'https://github.com/VitexSoftware/abraflexi-reminder',
    'img/abraflexi-reminder.svg',
    _('Remind your customers'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-reminder/composer.json')),
);

$utilsMenu->addMenuItem(
    _('Mailer for AbraFlexi'),
    'deb.php?package=abraflexi-mailer',
    'img/abraflexi-mailer.svg',
    _('Document Sender for AbraFlexi'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-mailer/composer.json')),
);

$utilsMenu->addMenuItem(
    _('Discomp To AbraFlexi'),
    'deb.php?package=discomp2abraflexi',
    'img/discomp2abraflexi.svg',
    _('Import Discomp pricelist into AbraFlexi'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/discomp2abraflexi/composer.json')),
);

$utilsMenu->addMenuItem(
    _('Redmine To AbraFlexi'),
    'deb.php?package=redmine2abraflexi',
    'img/redmine2abraflexi.svg',
    _('It generates an invoice in FlexiBee from the hours worked in Redmine'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/redmine2abraflexi/composer.json')),
);

$utilsMenu->addMenuItem(
    _('Debs to Deb'),
    'https://github.com/VitexSoftware/debs2deb',
    'img/debs2deb.svg',
    _('Gives you offline debian repository as debian package'),
    new \Ease\TWB5\Badge(sprintf(_('Current version %s'), '1.1')),
);

$utilsMenu->addMenuItem(
    _('Subreg to AbraFlexi'),
    'deb.php?package=subreg2abraflexi',
    'img/subreg2abraflexi.svg',
    _('Import Subreg Pricelist into AbraFlexi'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/subreg2abraflexi/composer.json')),
);

$utilsMenu->addMenuItem(
    _('AbraFlexi Backup'),
    'https://github.com/VitexSoftware/abraflexi-backup',
    'img/abraflexi-matcher.svg',
    _('Save AbraFlexi backup to disk'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-backup/composer.json')),
);

$utilsMenu->addMenuItem(
    _('AbraFlexi CLI'),
    'https://github.com/VitexSoftware/abraflexi-cli',
    'img/abraflexitools.svg',
    _('Manage AbraFlexi service using commandline'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-cli/composer.json')),
);

$utilsMenu->addMenuItem(
    _('AbraFlexi Config'),
    'https://github.com/VitexSoftware/abraflexi-config',
    'img/abraflexi-matcher.svg',
    _('Shared configuration for AbraFlexi applications'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-config/composer.json')),
);

$utilsMenu->addMenuItem(
    _('AbraFlexi Confirmation Sender'),
    'https://github.com/VitexSoftware/abraflexi-confirmation-sender',
    'img/abraflexi-mailer.svg',
    _('Listens to webhooks and sends transaction confirmations'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-confirmation-sender/composer.json')),
);

$utilsMenu->addMenuItem(
    _('AbraFlexi Contract Invoices'),
    'deb.php?package=abraflexi-contract-invoices',
    'img/abraflexi-matcher.svg',
    _('Trigger contracts to generate invoices'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-contract-invoices/composer.json')),
);

$utilsMenu->addMenuItem(
    _('AbraFlexi Contractor'),
    'https://github.com/VitexSoftware/AbraFlexi-Contractor',
    'img/abraflexi-matcher.svg',
    _('Customize and print AbraFlexi contracts'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-contractor/composer.json')),
);

$utilsMenu->addMenuItem(
    _('AbraFlexi Email Importer'),
    'deb.php?package=abraflexi-email-importer',
    'img/abraflexi-mailer.svg',
    _('Import invoices from email inbox'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-email-importer/composer.json')),
);

$utilsMenu->addMenuItem(
    _('AbraFlexi ISDS'),
    'https://github.com/VitexSoftware/abraflexi-isds',
    'img/abraflexi-matcher.svg',
    _('Synchronize Czech ISDS to AbraFlexi events'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-isds/composer.json')),
);

$utilsMenu->addMenuItem(
    _('AbraFlexi Webhook Acceptor'),
    'https://github.com/VitexSoftware/abraflexi-webhook-acceptor',
    'img/abraflexi-matcher.svg',
    _('Accept and process incoming AbraFlexi webhooks'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-webhook-acceptor/composer.json')),
);

$utilsMenu->addMenuItem(
    _('AbraFlexi Zabbix'),
    'https://github.com/VitexSoftware/abraflexi-zabbix',
    'img/abraflexi-matcher.svg',
    _('Monitor AbraFlexi using Zabbix'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/abraflexi-zabbix/composer.json')),
);

$utilsMenu->addMenuItem(
    _('Kimai to AbraFlexi'),
    'https://github.com/VitexSoftware/Kimai2AbraFlexi',
    'img/redmine2abraflexi.svg',
    _('Convert Kimai timesheets into AbraFlexi invoices'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/kimai2abraflexi/composer.json')),
);

$utilsMenu->addMenuItem(
    _('Toggl to AbraFlexi'),
    'https://github.com/VitexSoftware/Toggl-to-AbraFlexi',
    'img/redmine2abraflexi.svg',
    _('Generate AbraFlexi invoices from Toggl records'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/toggl2abraflexi/composer.json')),
);

$utilsMenu->addMenuItem(
    _('WakaTime to AbraFlexi'),
    'https://github.com/VitexSoftware/Wakatime2AbraFlexi',
    'img/redmine2abraflexi.svg',
    _('Generate invoices from WakaTime entries'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/wakatime2abraflexi/composer.json')),
);

$utilsMenu->addMenuItem(
    _('XLS to AbraFlexi'),
    'https://github.com/VitexSoftware/xls2abraflexi',
    'img/abraflexi-matcher.svg',
    _('Custom XLS invoice importer for AbraFlexi'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/xls2abraflexi/composer.json')),
);

// MultiFlexi Components
$multiflexiMenu->addMenuItem(
    _('MultiFlexi CLI'),
    'https://github.com/VitexSoftware/multiflexi-cli',
    'img/multiflexi-cli.svg',
    _('Command line interface for MultiFlexi'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/multiflexi-cli/composer.json')),
    [],
    'multiflexi-cli',
);

$multiflexiMenu->addMenuItem(
    _('MultiFlexi TUI'),
    'https://github.com/VitexSoftware/multiflexi-tui',
    'img/multiflexi-tui.svg',
    _('Modern terminal user interface for MultiFlexi CLI'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/multiflexi-tui/composer.json')),
);

$multiflexiMenu->addMenuItem(
    _('MultiFlexi Executor'),
    'deb.php?package=multiflexi-executor',
    'img/multiflexi-executor.svg',
    _('Execute MultiFlexi jobs'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/multiflexi-executor/composer.json')),
);

$multiflexiMenu->addMenuItem(
    _('MultiFlexi Scheduler'),
    'https://github.com/VitexSoftware/multiflexi-scheduler',
    'img/multiflexi-scheduler.svg',
    _('Schedule MultiFlexi jobs'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/multiflexi-scheduler/composer.json')),
);

$multiflexiMenu->addMenuItem(
    _('MultiFlexi Probe'),
    'deb.php?package=multiflexi-probe',
    'img/multiflexi-probe.svg',
    _('Probe tool for testing MultiFlexi task launcher'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/multiflexi-probe/composer.json')),
);

$multiflexiMenu->addMenuItem(
    _('MultiFlexi Database'),
    'deb.php?package=multiflexi-migrations',
    'img/multiflexi-migrations.svg',
    _('Database migrations for MultiFlexi'),
    new \Ease\TWB5\Badge(ui\MainPageMenu::composerVersion('/usr/lib/multiflexi-migrations/composer.json')),
);

$multiflexiMenu->addLibraryItem(
    'https://github.com/VitexSoftware/php-vitexsoftware-multiflexi-core',
    _('MultiFlexi Core'),
    _('Core PHP classes for MultiFlexi'),
    'img/php-vitexsoftware-multiflexi-core.svg',
    'vitexsoftware/multiflexi-core',
);

$multiflexiMenu->addLibraryItem(
    'https://github.com/VitexSoftware/multiflexi-server',
    _('MultiFlexi Server'),
    _('PHP Slim 4 Server library for MultiFlexi API'),
    'img/php-vitexsoftware-multiflexi-server.svg',
    'vitexsoftware/multiflexi-server',
);

// $mainPageMenu->addMenuItem('img/tux-server.png', _('Hosting'), 'hosting.php',
//    _('Specializovaný hosting'));
$oPage->body->addTagClass('home');
$oPage->head->addItem('<meta property="og:title" content="Vitex Software">');
$oPage->head->addItem('<meta property="og:description" content="'._('Accounting automation for AbraFlexi and Pohoda and open source projects.').'">');
$oPage->head->addItem('<meta property="og:image" content="https://vitexsoftware.cz/img/magnetic-nymph-vitexsoftware.png">');
$oPage->head->addItem('<meta name="twitter:card" content="summary_large_image">');

$home = $oPage->container->addItem(new \Ease\Html\DivTag(null, ['class' => 'vs-home']));
$home->addItem(ui\HomePage::hero());
$home->addItem('<div class="spectrum"></div>');
$home->addItem(ui\HomePage::products());
$home->addItem(ui\HomePage::pricing());
$home->addItem('<div class="spectrum"></div>');
$home->addItem(ui\HomePage::projects());
$home->addItem(ui\HomePage::catalog([
    _('Applications') => $appMenu,
    _('MultiFlexi Components') => $multiflexiMenu,
    _('Utilities') => $utilsMenu,
    _('Libraries') => $libMenu,
]));
$home->addItem(ui\HomePage::news());
$home->addItem(ui\HomePage::activity());
$home->addItem(ui\HomePage::about());
$home->addItem(ui\HomePage::cta());

$oPage->addItem(new \VSCZ\ui\PageBottom());

$oPage->draw();
