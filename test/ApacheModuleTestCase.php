<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

abstract class ApacheModuleTestCase extends TestCase
{
    protected function assertApacheModuleLoaded(string $module): void
    {
        $process = proc_open(
            ['/usr/sbin/apache2ctl', '-M'],
            [
                0 => ['file', '/dev/null', 'r'],
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $pipes,
        );

        if (!is_resource($process)) {
            self::fail('Could not inspect the Apache modules.');
        }

        $output = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        $error = stream_get_contents($pipes[2]);
        fclose($pipes[2]);
        $exitCode = proc_close($process);

        if ($output === false || $error === false) {
            self::fail('Could not read Apache module inspection output.');
        }

        self::assertSame(0, $exitCode, 'Apache module inspection failed: ' . trim($error));
        self::assertStringContainsString($module . ' (shared)', $output . $error);
    }
}
