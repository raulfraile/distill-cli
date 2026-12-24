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
use Distill\Distill;
use Distill\Exception\ExceptionInterface;
use Distill\Exception\IO\Input\FileUnknownFormatException;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Formatter\OutputFormatter;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\ConsoleOutputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class ExtractCommand extends Command
{
    /**
     * {@inheritdoc}
     */
    protected function configure(): void
    {
        $this
            ->setName('extract')
            ->setDescription('Extracts files from a compressed archive')
            ->addArgument('file', InputArgument::REQUIRED, 'Compressed archive')
            ->addArgument('target', InputArgument::OPTIONAL, 'Destination', '.')
        ;
    }

    /**
     * {@inheritdoc}
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $file = $input->getArgument('file');
        $target = $input->getArgument('target');

        $output->writeln(sprintf("distill-cli %s by Raul Fraile.\n", Application::VERSION));
        $output->write(sprintf(
            "Uncompressing '%s' into '%s' ",
            OutputFormatter::escape($file),
            OutputFormatter::escape($target)
        ));

        $error = 'The file could not be extracted';
        try {
            if ((new Distill())->extract($file, $target)) {
                $output->writeln('[<info>OK</info>]');

                return self::SUCCESS;
            }
        } catch (FileUnknownFormatException) {
            // its message says that the file is not readable
            $error = sprintf('The format of "%s" is unknown', $file);
        } catch (ExceptionInterface|\RuntimeException $e) {
            $error = $e->getMessage();
        }

        $output->writeln('[<error>ERROR</error>]');
        $errorOutput = $output instanceof ConsoleOutputInterface ? $output->getErrorOutput() : $output;
        $errorOutput->writeln('<error>'.OutputFormatter::escape($error).'</error>');

        return self::FAILURE;
    }
}
