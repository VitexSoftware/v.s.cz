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

$oPage->addItem(new ui\PageTop(_('AbraFlexi ClientZone — Vitex Software')));

// ── HERO ─────────────────────────────────────────────────────────────────────
$hero = $oPage->container->addItem(new \Ease\Html\DivTag(null, ['class' => 'text-center py-5']));
$hero->addItem(new \Ease\Html\ImgTag('img/clientzone.svg', 'AbraFlexi ClientZone', ['style' => 'height: 90px', 'class' => 'mb-3']));
$hero->addItem(new \Ease\Html\H1Tag(_('AbraFlexi ClientZone')));
$hero->addItem(new \Ease\Html\PTag(
    _('Klientská zóna napojená na AbraFlexi'),
    ['class' => 'lead'],
));
$hero->addItem(new \Ease\Html\PTag(
    _('Zákazníci si prohlížejí ceník, objednávají služby, spravují kontaktní údaje a pracují s fakturami a objednávkami — bez přímého přístupu do AbraFlexi.'),
    ['class' => 'text-muted'],
));
$hero->addItem(new \Ease\Html\DivTag([
    new \Ease\TWB5\LinkButton('https://shop.vitexsoftware.com/', '▶ '._('Otevřít živou ukázku'), 'primary', ['class' => 'btn-lg mt-2 me-2']),
    new \Ease\TWB5\LinkButton('https://github.com/VitexSoftware/AbraFlexi-ClientZone', '↗ '._('Zobrazit na GitHubu'), 'outline-secondary', ['class' => 'btn-lg mt-2']),
]));

// ── CO TO UMÍ ────────────────────────────────────────────────────────────────
$oPage->container->addItem(new \Ease\Html\H2Tag(_('Co to umí'), ['class' => 'text-center mt-4']));

$schopnosti = [
    [
        'ico' => 'fa-cart-shopping',
        'nadpis' => _('Ceník a objednávky'),
        'body' => [
            _('Položky označené štítky ESHOP a AKTIVNI nabízí administrátor'),
            _('Objednávka s volitelnými parametry přes pluginy'),
        ],
    ],
    [
        'ico' => 'fa-gauge-high',
        'nadpis' => _('Dashboard'),
        'body' => [
            _('Souhrn obchodního vztahu a celková útrata'),
            _('Neuhrazené faktury včetně dat upomínek'),
        ],
    ],
    [
        'ico' => 'fa-file-invoice',
        'nadpis' => _('Doklady'),
        'body' => [
            _('Historie objednávek a faktur'),
            _('Zobrazení PDF, stažení ISDOC, odeslání e-mailem'),
        ],
    ],
    [
        'ico' => 'fa-user-shield',
        'nadpis' => _('Účet a GDPR'),
        'body' => [
            _('Registrace, přihlášení a obnova hesla'),
            _('Správa kontaktních údajů a volitelné hashování hesel'),
        ],
    ],
];

$schopnostiRow = $oPage->container->addItem(new \Ease\TWB5\Row(null, 0, ['class' => 'g-3 mt-1']));

foreach ($schopnosti as $s) {
    $telo = new \Ease\Html\DivTag(null, ['class' => 'card-body']);
    $telo->addItem(new \Ease\Html\DivTag(
        '<i class="fas '.$s['ico'].' fa-2x text-secondary"></i>',
        ['class' => 'text-center mb-2'],
    ));
    $telo->addItem(new \Ease\Html\H3Tag($s['nadpis'], ['class' => 'h5 text-center']));
    $ul = $telo->addItem(new \Ease\Html\UlTag());

    foreach ($s['body'] as $li) {
        $ul->addItemSmart($li);
    }

    $col = $schopnostiRow->addColumn(6);
    $col->addTagClass('col-lg-3');
    $col->addItem(new \Ease\TWB5\Card($telo, ['class' => 'h-100 shadow-sm']));
}

// ── MODULY ───────────────────────────────────────────────────────────────────
$oPage->container->addItem(new \Ease\Html\H2Tag(_('Moduly pro objednávky'), ['class' => 'text-center mt-5']));
$oPage->container->addItem(new \Ease\Html\PTag(
    _('Zpracování objednaných položek lze rozšířit moduly. Ty se načítají ze složky orderplugins a dodávají se jako samostatné balíčky, například kredit pro VoIP nebo doménové kredity.'),
    ['class' => 'text-center text-muted'],
));

// ── INSTALACE ────────────────────────────────────────────────────────────────
$oPage->container->addItem(new \Ease\Html\H2Tag(_('Instalace'), ['class' => 'text-center mt-5']));
$oPage->container->addItem(new \Ease\Html\PTag(
    _('Balíček je k dispozici pro Debian a Ubuntu z repozitáře Vitex Software.'),
    ['class' => 'text-center'],
));
$oPage->container->addItem(new \Ease\Html\DivTag(
    new \Ease\Html\PreTag("apt install abraflexi-clientzone"),
    ['class' => 'text-center mb-3'],
));

// ── ZÁVĚREČNÉ CTA ────────────────────────────────────────────────────────────
$cta = $oPage->container->addItem(new \Ease\Html\DivTag(null, ['class' => 'text-center py-5']));
$cta->addItem(new \Ease\Html\H2Tag(_('Chcete klientskou zónu u sebe?')));
$cta->addItem(new \Ease\Html\PTag(
    _('Nasazení na míru, napojení na vaši AbraFlexi a nastavení ceníku zajistíme. Ozvěte se, pomůžeme s nasazením.'),
    ['class' => 'lead'],
));
$cta->addItem(new \Ease\TWB5\LinkButton('kontakt.php', _('Nezávazně poptat').' →', 'primary', ['class' => 'btn-lg']));

$oPage->addItem(new ui\PageBottom());

$oPage->draw();
