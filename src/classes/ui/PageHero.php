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
 * Header of a subpage: title, lead and actions.
 */
class PageHero extends \Ease\Html\SectionTag
{
    /**
     * @param string $title        page title (H1)
     * @param string $lead         one-sentence description
     * @param mixed  $actions      buttons or other content under the lead
     * @param mixed  $visual       optional hero visual (image markup or node)
     * @param string $visualCaption optional caption under the visual
     */
    public function __construct(string $title, string $lead = '', $actions = null, $visual = null, string $visualCaption = '')
    {
        parent::__construct(null, ['class' => 'page-hero']);

        $inner = $this->addItem(new \Ease\Html\DivTag(null, ['class' => 'page-hero-inner']));
        $copy = $inner->addItem(new \Ease\Html\DivTag(null, ['class' => 'page-hero-copy']));

        $copy->addItem(new \Ease\Html\H1Tag($title));

        if ($lead !== '') {
            $copy->addItem(new \Ease\Html\PTag($lead, ['class' => 'lead']));
        }

        if ($actions !== null) {
            $copy->addItem(new \Ease\Html\DivTag($actions, ['class' => 'page-hero-actions']));
        }

        if ($visual !== null) {
            $figure = new \Ease\Html\FigureTag($visual, ['class' => 'page-hero-visual']);

            if ($visualCaption !== '') {
                $figure->addItem(new \Ease\Html\FigCaptionTag($visualCaption));
            }

            $inner->addItem(new \Ease\Html\DivTag($figure, ['class' => 'page-hero-aside']));
        }
    }
}
