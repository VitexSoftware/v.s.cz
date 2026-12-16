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

namespace VSCZ\ui;

/**
 * Sections of the homepage ("cyber hippies" design): cosmic hero with the MultiFlexi feed,
 * products, pricing, projects, tool catalog, news, about and call to action.
 */
class HomePage
{
    public static function hero(): string
    {
        $t = static fn (string $text): string => _($text);

        $feed = '';

        foreach ([
            ['--series-2', 'bank', $t('Fio bank statement imported'), $t('23 transactions in Pohoda'), '06:00'],
            ['--series-1', 'link', $t('Payments matched to invoices'), $t('in AbraFlexi, by variable symbol'), '06:02'],
            ['--series-3', 'mail', $t('Payment reminders sent'), $t('only to overdue customers'), '07:30'],
            ['--series-5', 'down', $t('Received invoices from e-mail'), $t('loaded into AbraFlexi'), '08:00'],
            ['--series-4', 'chart', $t('Weekly digest for the management'), $t('receivables and cash flow'), '08:15'],
            ['--series-2', 'bank', $t('Raiffeisenbank transactions'), $t('bank movements in AbraFlexi'), '09:00'],
        ] as [$color, $icon, $title, $detail, $time]) {
            $feed .= '<div class="cycle-item"><div class="ic">'.self::uiIcon($icon).'</div><div><b>'.$title.'</b><span>'.$detail.'</span></div><time>'.$time.'</time></div>';
        }

        return <<<HTML
<section class="hero">
  <div class="wrap hero-grid">
    <div class="hero-copy">
      <h1>{$t('Accounting automation and')} {$t('open source projects')}</h1>
      <p class="lead">{$t('We save time, simplify work and give modern technology a meaning. We are Vitex Software')}</p>
      <div class="hero-ctas">
        <a class="btn btn-glow" href="#produkty">{$t('What we automate for you')}</a>
        <a class="btn btn-line" href="#onas">{$t('About us')}</a>
      </div>
    </div>
    <div class="live" aria-label="{$t('Example of a MultiFlexi morning')}">
      <div class="live-head"><b>MultiFlexi</b> {$t('this morning, an example')}</div>
      <div class="cycle" data-cycle="4">{$feed}</div>
    </div>
  </div>
</section>
HTML;
    }

    public static function products(): string
    {
        $t = static fn (string $text): string => _($text);

        return <<<HTML
<section id="produkty">
  <div class="wrap">
    <div class="head-row">
      <div class="reveal">
        <h2>{$t('Smart solutions for your business')}</h2>
      </div>
      <div class="aside reveal" style="--d:1">{$t('Less manual work.')}<br>{$t('More time for what matters.')}</div>
    </div>

    <div class="duo">
      <div class="big-card reveal">
        <div class="badge-ic"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8M8 11h2m2 0h2M8 14h2m2 0h2M8 17h2m2 0h2"/></svg></div>
        <h3>{$t('Accounting automation')}</h3>
        <div class="sub">{$t('AbraFlexi and Pohoda via MultiFlexi')}</div>
        <p>{$t('We connect your accounting with the bank, e-mail and other services. Statements, payment matching, reminders and reports run by themselves – we host and watch over it for you. 78 ready-made automations from 290 CZK a month.')}</p>
        <div class="foot">
          <div class="hero-ctas">
            <a class="btn btn-glow btn-sm" href="#cenik">{$t('Pricing')}</a>
            <a class="btn btn-line btn-sm" href="automatizace.php">{$t('All automations')}</a>
          </div>
          <div class="mini-icons">
            <span>{$t('Banks')}</span><span>AbraFlexi</span><span>Pohoda</span><span>{$t('E-mail')}</span>
          </div>
        </div>
      </div>
      <div class="big-card reveal">
        <div class="badge-ic"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M8 7l-5 5 5 5M16 7l5 5-5 5M14 4l-4 16"/></svg></div>
        <h3>{$t('Open source projects')}</h3>
        <div class="sub">{$t('We share what works')}</div>
        <p>{$t('Everything the automations run on is open – on GitHub and as 500+ packages for Debian and Ubuntu.')}</p>
        <div class="foot">
          <a class="btn btn-line btn-sm" href="projects.php">{$t('Projects')}</a>
          <div class="mini-icons">
            <span><i class="fa-brands fa-github"></i> GitHub</span><span><i class="fa-solid fa-box"></i> {$t('Packages')}</span>
          </div>
        </div>
      </div>
    </div>

    <ol class="steps">
      <li class="step"><h3>{$t('15 minutes on your data')}</h3><p>{$t('We show you what can be automated in your company. No obligation.')}</p></li>
      <li class="step"><h3>{$t('We connect and configure')}</h3><p>{$t('Credentials are kept safely in one place by MultiFlexi.')}</p></li>
      <li class="step"><h3>{$t('It runs and we watch over it')}</h3><p>{$t('Monitoring reports problems before you notice them.')}</p></li>
    </ol>
  </div>
</section>
HTML;
    }

    public static function pricing(): string
    {
        $t = static fn (string $text): string => _($text);
        $plans = '';

        foreach ([
            ['', $t('Start'), $t('try one automation'), '290 '.$t('CZK'), $t('setup 2 900 CZK one-off'), [$t('1 automation of your choice'), $t('hosting included'), $t('tool updates'), $t('e-mail support')]],
            ['hot', $t('Operation'), $t('a typical company on AbraFlexi / Pohoda'), '690 '.$t('CZK'), $t('setup 4 900 CZK one-off'), [$t('2–3 automations of your choice'), $t('hosting + monitoring'), $t('automatic updates'), $t('priority support')]],
            ['', $t('Turnkey'), $t('complex operation and customisation'), $t('from').' 1 490 '.$t('CZK'), $t('setup from 9 900 CZK one-off'), [$t('unlimited automations'), $t('custom changes'), $t('priority SLA + phone'), $t('monthly report')]],
        ] as $i => [$class, $name, $for, $amount, $setup, $features]) {
            $tag = $class === 'hot' ? '<span class="tag">'.$t('most popular').'</span>' : '';
            $button = $class === 'hot' ? 'btn-glow' : 'btn-line';
            $plans .= '<div class="price '.$class.' reveal" style="--d:'.$i.'">'.$tag
                .'<h3>'.$name.'</h3><span class="dim">'.$for.'</span>'
                .'<div class="amount">'.$amount.' <small>/ '.$t('month').'</small></div>'
                .'<div class="setup">'.$setup.'</div>'
                .'<ul><li>'.implode('</li><li>', $features).'</li></ul>'
                .'<a class="btn '.$button.'" href="kontakt.php">'.$t('I am interested').'</a></div>';
        }

        return <<<HTML
<section id="cenik">
  <div class="wrap">
    <div class="head-row"><div class="reveal">
      <h2>{$t('One automation saves more than it costs')}</h2>
      <p class="dim">{$t('Paying a year in advance = 2 months of operation free.')}</p>
    </div></div>
    <div class="pricing">{$plans}</div>
    <p class="fine">{$t('Prices are final, we are not VAT payers.')}</p>
  </div>
</section>
HTML;
    }

    public static function projects(): string
    {
        $t = static fn (string $text): string => _($text);
        $cards = '';

        foreach ([
            ['--series-1', 'https://multiflexi.eu/', 'img/multiflexi.svg', 'MultiFlexi', $t('Runs, schedules and watches integrations on top of AbraFlexi and Pohoda.')],
            ['--series-3', 'mcprack.php', 'img/mcprack.svg', 'MCPRack', $t('Catalog of MCP servers and configuration generator for AI tools.')],
            ['--series-5', 'clientzone.php', 'img/clientzone.svg', 'AbraFlexi ClientZone', $t('Customer self-service portal on top of AbraFlexi: price list, orders, invoices.')],
            ['--series-4', 'https://github.com/VitexSoftware/jaspercompiler', 'img/jaspercompiler.svg', 'Jasper Compiler', $t('Jasper report compiler with AbraFlexi support.')],
            ['--series-2', 'https://github.com/Spoje-NET/php-flexibee', 'img/php-flexibee.svg', 'PHP AbraFlexi', $t('Library for the AbraFlexi REST API.')],
        ] as $i => [$color, $url, $icon, $name, $text]) {
            $cards .= '<a class="proj reveal" href="'.$url.'"><div class="top"><img src="'.$icon.'" alt=""><b>'.$name.'</b></div><p>'.$text.'</p></a>';
        }

        return <<<HTML
<section id="projekty">
  <div class="wrap">
    <div class="head-row">
      <div class="reveal">
        <h2>{$t('Open source that makes sense')}</h2>
      </div>
      <a class="link-more reveal" href="projects.php">{$t('Show all projects')}</a>
    </div>
    <div class="projects">{$cards}</div>
  </div>
</section>
HTML;
    }

    /**
     * Tool catalog: the original homepage menus as tabs.
     *
     * @param array<string, \Ease\Html\DivTag> $menus tab label => menu
     */
    public static function catalog(array $menus): \Ease\Html\DivTag
    {
        $tabs = '';
        $panels = new \Ease\Html\DivTag(null, ['class' => 'catalog-panels']);
        $first = true;

        foreach ($menus as $label => $menu) {
            $key = 'cat'.substr(md5($label), 0, 6);
            $tabs .= '<button type="button" role="tab" data-tab="'.$key.'" aria-selected="'.($first ? 'true' : 'false').'"'.($first ? ' class="active"' : '').'>'.$label.'</button>';
            $panels->addItem(new \Ease\Html\DivTag($menu, ['class' => 'catalog-panel'.($first ? ' active' : ''), 'data-panel' => $key, 'role' => 'tabpanel']));
            $first = false;
        }

        $section = new \Ease\Html\DivTag(null, ['class' => 'wrap']);
        $section->addItem('<div class="head-row"><div class="reveal"><h2>'._('Everything we have built').'</h2></div></div>');
        $section->addItem(new \Ease\Html\DivTag([
            '<div class="catalog-tabs" role="tablist">'.$tabs.'</div>',
            $panels,
        ], ['data-tabs' => '', 'class' => 'reveal']));

        return new \Ease\Html\DivTag($section, ['id' => 'katalog', 'class' => 'catalog-section']);
    }

    /**
     * Latest articles in the current language.
     */
    public static function news(): string
    {
        try {
            $rows = (new \VSCZ\News())->listingQuery()
                ->where('language', \Ease\Locale::singleton()->get2Code())
                ->orderBy('news.DatCreate DESC')
                ->limit(3)
                ->fetchAll();
        } catch (\Throwable $exception) {
            return '';
        }

        if (empty($rows)) {
            return '';
        }

        $cards = '';

        foreach ($rows as $i => $row) {
            $cards .= '<a class="proj reveal" href="article.php?id='.(int) $row['id'].'">'
                .'<span class="dim">'.date('j. n. Y', strtotime((string) $row['DatCreate'])).'</span>'
                .'<b>'.htmlspecialchars((string) $row['title']).'</b></a>';
        }

        $head = _('From the workshop');
        $title = _('News and releases');
        $all = _('All articles');

        return <<<HTML
<section id="novinky">
  <div class="wrap">
    <div class="head-row">
      <div class="reveal"><h2>{$title}</h2></div>
      <a class="link-more reveal" href="articles.php">{$all}</a>
    </div>
    <div class="projects">{$cards}</div>
  </div>
</section>
HTML;
    }

    /**
     * Coding activity: this week from WakaTime, languages and GitHub pushes.
     */
    public static function activity(): string
    {
        $days = Activity::days();
        $langs = Activity::languages();
        $github = Activity::github();

        if (empty($days) && empty($langs) && empty($github['repos'])) {
            return '';
        }

        $t = static fn (string $text): string => _($text);
        $weekdays = [1 => _('Mon'), _('Tue'), _('Wed'), _('Thu'), _('Fri'), _('Sat'), _('Sun')];
        $hours = static fn (int $minutes): string => intdiv($minutes, 60).' h '.($minutes % 60).' min';
        $comma = str_starts_with((string) \Ease\Locale::$localeUsed, 'cs') ? ',' : '.';
        $decimal = static fn (float $value): string => number_format($value, 1, $comma, '');

        // Week in code: WakaTime labels are relative (…, Tue, Today), the last one is today.
        $bars = '';
        $total = array_sum($days);
        $max = max(1, ...array_values($days ?: [1]));
        $count = \count($days);
        $i = 0;

        foreach (array_values($days) as $minutes) {
            $back = $count - 1 - $i;
            $label = $back === 0 ? _('Today') : $weekdays[(int) date('N', strtotime("-{$back} days"))];
            $height = max(3, (int) round($minutes / $max * 100));
            $bars .= '<div class="act-bar'.($back === 0 ? ' today' : '').'" title="'.$label.': '.$hours($minutes).'" style="--i:'.$i.'">'
                .'<span class="v">'.$decimal($minutes / 60).'</span><i style="height:'.$height.'%"></i><span class="l">'.$label.'</span></div>';
            ++$i;
        }

        // Languages: named ones first, "Other" at the end.
        $other = $langs['Other'] ?? 0;
        unset($langs['Other']);
        $top = \array_slice($langs, 0, 5, true);
        $other += array_sum(\array_slice($langs, 5));
        $segments = $legend = '';
        $colors = ['--series-1', '--series-2', '--series-3', '--series-4', '--series-5'];
        $n = 0;

        foreach ($top as $name => $percent) {
            $color = 'var('.$colors[$n++ % 5].')';
            $segments .= '<i style="width:'.$percent.'%;background:'.$color.'" title="'.htmlspecialchars($name).' '.$percent.' %"></i>';
            $legend .= '<li><span class="dot" style="background:'.$color.'"></span>'.htmlspecialchars($name).'<b>'.number_format($percent, 1, $comma, ' ').' %</b></li>';
        }

        if ($other > 0) {
            $segments .= '<i style="width:'.$other.'%;background:var(--color-rule)"></i>';
            $legend .= '<li><span class="dot" style="background:var(--color-rule)"></span>'.$t('Other').'<b>'.number_format($other, 1, $comma, ' ').' %</b></li>';
        }

        // GitHub: most active repositories and a 7-day strip.
        $repos = '';

        foreach ($github['repos'] ?? [] as $repo) {
            [$owner, $name] = explode('/', $repo['name'], 2) + [1 => ''];
            $repos .= '<li><a href="https://github.com/'.htmlspecialchars($repo['name']).'"><span class="owner">'.htmlspecialchars($owner).'/</span>'.htmlspecialchars($name).'</a>'
                .'<span class="meta"><b>'.sprintf(_('%d pushes'), $repo['pushes']).'</b>, '.Activity::ago($repo['last']).'</span></li>';
        }

        $strip = '';
        $peak = max(1, ...array_values($github['daily'] ?? [1]));

        foreach ($github['daily'] ?? [] as $date => $events) {
            $strip .= '<i title="'.date('j. n.', strtotime($date)).': '.$events.'" style="--a:'.round(0.12 + 0.88 * $events / $peak, 2).'"></i>';
        }

        $weekTotal = $hours($total);

        return <<<HTML
<section id="aktivita">
  <div class="wrap">
    <div class="head-row">
      <div class="reveal"><h2>{$t('What we are working on right now')}</h2></div>
      <div class="aside reveal" style="--d:1">{$t('Live data from WakaTime and GitHub.')}</div>
    </div>
    <div class="activity">
      <div class="act-card reveal">
        <div class="act-head"><span>{$t('This week in code')}</span><b>{$weekTotal}</b></div>
        <div class="act-bars">{$bars}</div>
      </div>
      <div class="act-card reveal">
        <div class="act-head"><span>{$t('Languages')}</span><a href="https://wakatime.com/@Vitex">WakaTime</a></div>
        <div class="act-stack">{$segments}</div>
        <ul class="act-legend">{$legend}</ul>
      </div>
      <div class="act-card reveal">
        <div class="act-head"><span>{$t('On GitHub this week')}</span><a href="https://github.com/Vitexus">GitHub</a></div>
        <ul class="act-repos">{$repos}</ul>
        <div class="act-strip" aria-hidden="true">{$strip}</div>
      </div>
    </div>
  </div>
</section>
HTML;
    }

    public static function about(): string
    {
        $t = static fn (string $text): string => _($text);

        return <<<HTML
<section id="onas">
  <div class="wrap">
    <div class="portrait-card reveal">
      <div class="portrait-media">
        <img src="img/vitex-portrait-1536.webp" srcset="img/vitex-portrait-900.webp 900w, img/vitex-portrait-1536.webp 1536w" sizes="(max-width: 900px) 100vw, 760px" alt="Vítězslav Dvořák" width="1536" height="1024" loading="lazy">
        
      </div>
      <div class="portrait-copy">
        <blockquote class="reveal" style="--d:2">{$t('A small workshop with a big heart for open source. We write, set up and watch over the automations ourselves.')}</blockquote>
        <p class="reveal" style="--d:3">{$t('Vitex Software builds integrations for AbraFlexi and Pohoda and gives everything it writes back to the community – on GitHub and as packages for Debian and Ubuntu.')}</p>
        <div class="facts reveal" style="--d:4">
          <div><b>78</b><span>{$t('automations')}</span></div>
          <div><b>500+</b><span>{$t('packages')}</span></div>
          <div><b>2012</b><span>{$t('since')}</span></div>
        </div>
        <div class="portrait-foot reveal" style="--d:5">
          <a class="btn btn-glow" href="kontakt.php">{$t('Book 15 minutes')}</a>
          <span class="hand signature">Vítězslav Dvořák</span>
        </div>
        <p class="motto-line">{$t('A better world starts with good software')}</p>
      </div>
    </div>
  </div>
</section>
HTML;
    }

    public static function cta(): string
    {
        $t = static fn (string $text): string => _($text);

        return <<<HTML
<section id="kontakt">
  <div class="wrap">
    <div class="cta reveal">
      <img class="cta-avatar" src="img/vitex-avatar-240.webp" alt="Vítězslav Dvořák" width="96" height="96" loading="lazy">
      <h2>{$t('15 minutes and we will show you')} {$t('on your own data.')}</h2>
      <p>{$t('so, shall we try it?')} {$t('One automation usually saves more working hours in a month than it costs for a whole year.')}</p>
      <div class="hero-ctas">
        <a class="btn btn-glow" href="mailto:info@vitexsoftware.cz">info@vitexsoftware.cz</a>
        <a class="btn btn-line" href="tel:+420739778202">+420 739 778 202</a>
      </div>
    </div>
  </div>
</section>
HTML;
    }

    private static function uiIcon(string $name): string
    {
        $paths = [
            'bank' => 'M3 10h18M5 10v8m4-8v8m6-8v8m4-8v8M3 21h18M12 3l9 5H3z',
            'link' => 'M9 15l6-6M10 6l1-1a4 4 0 0 1 6 6l-1 1M14 18l-1 1a4 4 0 0 1-6-6l1-1',
            'mail' => 'M4 6h16v12H4zM4 7l8 6 8-6',
            'down' => 'M12 3v12m-5-5l5 5 5-5M4 19h16',
            'chart' => 'M4 19V9m6 10V5m6 14v-7m4 7H2',
        ];

        return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="'.$paths[$name].'"/></svg>';
    }
}
