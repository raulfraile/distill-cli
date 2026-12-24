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

namespace Distill\Cli\Command;

use Distill\Cli\Application;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class AboutCommand extends Command
{
    /**
     * {@inheritdoc}
     */
    protected function configure(): void
    {
        $this
            ->setName('about')
            ->setDescription('Shows information about distill-cli')
        ;
    }

    /**
     * {@inheritdoc}
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln([
            '',
            sprintf(' <info>Distill CLI</info> <comment>%s</comment>', Application::VERSION),
            ' ~~~~~~~~~~~~~~~~~~~~',
            ' Command line tool to extract files from compressed archives: zip, rar, 7z, tar, tar.gz, tar.bz2, tar.xz, gz,',
            ' bz2, xz, phar, cab, iso, deb, rpm and more. Some formats need other commands, such as 7z or unrar.',
            '',
            ' Available commands:',
            '   <info>extract <file> [<target>]</info>  Extracts files from a compressed archive.',
            '                                Example: <comment>$ distill-cli extract example.tar.gz example/</comment>',
        ]);
        if ($this->getApplication()?->has('self-update')) {
            $output->writeln('   <info>self-update</info>                  Updates distill-cli to the latest version.');
        }
        $output->writeln('');

        return self::SUCCESS;
    }
}
