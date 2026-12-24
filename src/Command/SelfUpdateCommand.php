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

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Self update command.
 *
 * @author Igor Wiedler <igor@wiedler.ch>
 * @author Stephane PY <py.stephane1@gmail.com>
 * @author Grégoire Pineau <lyrixx@lyrixx.info>
 * @author Raul Fraile <raulfraile@gmail.com>
 */
class SelfUpdateCommand extends Command
{
    const URL = 'https://github.com/raulfraile/distill-cli/releases/latest/download/distill-cli.phar';

    /**
     * Constructor.
     * @param string $file Path of the phar to update.
     * @param string $url  URL of the latest version. The checksum must be in the same URL, ended in ".sha256".
     */
    public function __construct(protected string $file, protected string $url = self::URL)
    {
        parent::__construct();
    }

    /**
     * {@inheritdoc}
     */
    protected function configure(): void
    {
        $this
            ->setName('self-update')
            ->setAliases(['selfupdate'])
            ->setDescription('Updates distill-cli.phar to the latest version')
        ;
    }

    /**
     * {@inheritdoc}
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // the file has the format of the sha256sum command
        $checksum = substr((string) @file_get_contents($this->url.'.sha256'), 0, 64);
        if (1 !== preg_match('/^[0-9a-f]{64}$/', $checksum)) {
            return $this->fail($output, 'Unable to check the latest version.');
        }

        if ($checksum === hash_file('sha256', $this->file)) {
            $output->writeln('<info>distill-cli is already up to date.</info>');

            return self::SUCCESS;
        }

        $contents = @file_get_contents($this->url);
        if (false === $contents) {
            return $this->fail($output, 'Unable to download the latest version.');
        }

        if ($checksum !== hash('sha256', $contents)) {
            return $this->fail($output, 'The download is corrupt. Please run the command again.');
        }

        // in the same directory, to replace the file at once
        $temporaryFile = $this->file.'.'.uniqid().'.tmp';
        if (strlen($contents) !== @file_put_contents($temporaryFile, $contents)
            || !@chmod($temporaryFile, fileperms($this->file) & 0777)
            || !@rename($temporaryFile, $this->file)) {
            @unlink($temporaryFile);

            return $this->fail($output, sprintf('Unable to write "%s". You may need other permissions.', $this->file));
        }

        $output->writeln('<info>distill-cli updated.</info>');

        return self::SUCCESS;
    }

    protected function fail(OutputInterface $output, string $message): int
    {
        $output->writeln('<error>'.$message.'</error>');

        return self::FAILURE;
    }
}
