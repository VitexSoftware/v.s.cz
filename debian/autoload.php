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

require_once '/usr/share/php/Symfony/Contracts/Deprecation/autoload.php';

require_once '/usr/share/php/EaseTWB5Widgets/autoload.php';

require_once '/usr/share/php/EaseFluentPDO/autoload.php';

require_once '/usr/share/php/League/CommonMark/autoload.php';

require_once '/usr/share/php/Symfony/Component/HtmlSanitizer/autoload.php';

// Create a simple fallback autoloader
spl_autoload_register(function ($class): void {
    $file = str_replace('\\', '/', $class).'.php';

    if (strpos($class, 'VSCZ\\') === 0) {
        $file = '/usr/lib/vitexsoftware-website/classes/'.substr($file, 5);

        if (file_exists($file)) {
            include $file;
        }
    }
});
