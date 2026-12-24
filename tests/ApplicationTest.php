<?php

declare(strict_types=1);

namespace Distill\Cli\Tests;

use Distill\Cli\Application;
use Distill\Cli\Command\SelfUpdateCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Tester\ApplicationTester;
use Symfony\Component\Console\Tester\CommandTester;

class ApplicationTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir().'/'.uniqid('distill-cli-');
        mkdir($this->directory);
    }

    protected function tearDown(): void
    {
        foreach (glob($this->directory.'/{*/*,*}', GLOB_BRACE) as $path) {
            is_dir($path) ? rmdir($path) : unlink($path);
        }
        rmdir($this->directory);
    }

    public function testAboutIsTheDefaultCommand(): void
    {
        $tester = $this->runApplication([]);

        $this->assertSame(0, $tester->getStatusCode());
        $this->assertStringContainsString('Distill CLI '.Application::VERSION, $tester->getDisplay());
        $this->assertStringContainsString('extract <file> [<target>]', $tester->getDisplay());
        // it is only for the phar
        $this->assertStringNotContainsString('self-update', $tester->getDisplay());
    }

    public function testExtract(): void
    {
        file_put_contents($this->directory.'/<info>a.txt.gz', gzencode('contents'));
        $tester = $this->runApplication(['command' => 'extract', 'file' => $this->directory.'/<info>a.txt.gz', 'target' => $this->directory.'/target']);

        $this->assertSame(0, $tester->getStatusCode(), $tester->getDisplay());
        $this->assertStringContainsString("/<info>a.txt.gz' into", $tester->getDisplay());
        $this->assertStringContainsString('[OK]', $tester->getDisplay());
        $this->assertStringEqualsFile($this->directory.'/target/<info>a.txt', 'contents');
    }

    public function testExtractToTheCurrentDirectory(): void
    {
        file_put_contents($this->directory.'/a.txt.gz', gzencode('contents'));
        $workingDirectory = getcwd();
        chdir($this->directory);

        try {
            $this->assertSame(0, $this->runApplication(['command' => 'extract', 'file' => 'a.txt.gz'])->getStatusCode());
        } finally {
            chdir($workingDirectory);
        }

        $this->assertStringEqualsFile($this->directory.'/a.txt', 'contents');
        $this->assertFileExists($this->directory.'/a.txt.gz');
    }

    public function testExtractErrors(): void
    {
        file_put_contents($this->directory.'/fake.zip', 'this is not a zip file');
        file_put_contents($this->directory.'/file.unknown', 'contents');

        foreach (['missing.zip' => 'missing.zip', 'fake.zip' => 'is not valid', 'file.unknown' => 'is unknown'] as $file => $error) {
            $tester = $this->runApplication(['command' => 'extract', 'file' => $this->directory.'/'.$file, 'target' => $this->directory.'/target']);

            $this->assertSame(1, $tester->getStatusCode(), $file);
            $this->assertStringContainsString('[ERROR]', $tester->getDisplay());
            $this->assertStringContainsString($error, $tester->getErrorOutput());
        }
    }

    public function testSelfUpdate(): void
    {
        $file = $this->directory.'/distill-cli.phar';
        $latest = $this->directory.'/latest.phar';
        file_put_contents($file, 'old');
        chmod($file, 0755);
        $tester = new CommandTester(new SelfUpdateCommand($file, $latest));

        $this->assertSame(1, $tester->execute([]));
        $this->assertStringContainsString('Unable to check', $tester->getDisplay());

        file_put_contents($latest.'.sha256', hash('sha256', 'new').'  distill-cli.phar');
        $this->assertSame(1, $tester->execute([]));
        $this->assertStringContainsString('Unable to download', $tester->getDisplay());

        file_put_contents($latest, 'other');
        $this->assertSame(1, $tester->execute([]));
        $this->assertStringContainsString('corrupt', $tester->getDisplay());
        $this->assertStringEqualsFile($file, 'old');

        file_put_contents($latest, 'new');
        $this->assertSame(0, $tester->execute([]));
        $this->assertStringEqualsFile($file, 'new');
        $this->assertSame(0755, fileperms($file) & 0777);

        $this->assertSame(0, $tester->execute([]));
        $this->assertStringContainsString('already up to date', $tester->getDisplay());
        $this->assertCount(3, glob($this->directory.'/*'));
    }

    private function runApplication(array $input): ApplicationTester
    {
        $application = new Application();
        $application->setAutoExit(false);
        $tester = new ApplicationTester($application);
        $tester->run($input, ['capture_stderr_separately' => true]);

        return $tester;
    }
}
