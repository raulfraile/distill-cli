<?php

/*
 * This file is part of the Distill CLI package.
 *
 * (c) Raul Fraile <raulfraile@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Distill\Cli;

use Distill\Cli\Command\AboutCommand;
use Distill\Cli\Command\ExtractCommand;
use Distill\Cli\Command\SelfUpdateCommand;
use Symfony\Component\Console\Application as BaseApplication;

class Application extends BaseApplication
{
    const VERSION = '2.0.0';

    public function __construct()
    {
        parent::__construct('Distill CLI', self::VERSION);

        $this->addCommands([new AboutCommand(), new ExtractCommand()]);

        $phar = \Phar::running(false);
        if ('' !== $phar) {
            // other installations are updated with Composer
            $this->addCommands([new SelfUpdateCommand($phar)]);
        }

        $this->setDefaultCommand('about');
    }
}
