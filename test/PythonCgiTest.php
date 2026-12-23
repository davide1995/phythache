<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class PythonCgiTest extends TestCase
{
    private const CGI_URL = 'http://127.0.0.1/test.py';
    private const STARTUP_TIMEOUT_SECONDS = 5;

    public function testPythonScriptRunsThroughApacheCgi(): void
    {
        $server = proc_open(
            ['/usr/local/bin/apache2-foreground'],
            [
                0 => ['file', '/dev/null', 'r'],
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $pipes,
        );

        if (!is_resource($server)) {
            self::fail('Could not start Apache to test Python CGI.');
        }

        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);

        try {
            $response = $this->requestCgiResponse($server, $pipes);
        } finally {
            proc_terminate($server);
            fclose($pipes[1]);
            fclose($pipes[2]);
            proc_close($server);
        }

        self::assertSame(200, $response['status']);
        self::assertStringContainsString('Python CGI diagnostics', $response['body']);
        self::assertStringContainsString('GATEWAY_INTERFACE: CGI/1.1', $response['body']);
    }

    private function requestCgiResponse($server, array $pipes): array
    {
        $context = stream_context_create([
            'http' => [
                'timeout' => 1,
                'ignore_errors' => true,
            ],
        ]);
        $deadline = microtime(true) + self::STARTUP_TIMEOUT_SECONDS;
        $serverOutput = '';

        do {
            $body = @file_get_contents(self::CGI_URL, false, $context);
            if ($body !== false) {
                $statusLine = $http_response_header[0] ?? '';
                if (preg_match('/^HTTP\/\S+\s+(\d{3})\b/', $statusLine, $matches) !== 1) {
                    self::fail('Apache returned an invalid HTTP status line: ' . $statusLine);
                }

                return [
                    'status' => (int) $matches[1],
                    'body' => $body,
                ];
            }

            $serverOutput .= $this->readAvailableOutput($pipes);
            $status = proc_get_status($server);
            if (!$status['running']) {
                self::fail(sprintf(
                    'Apache exited before serving the Python CGI script (exit code %d): %s',
                    $status['exitcode'],
                    trim($serverOutput),
                ));
            }

            usleep(100_000);
        } while (microtime(true) < $deadline);

        $serverOutput .= $this->readAvailableOutput($pipes);
        self::fail('Apache did not serve the Python CGI script in time: ' . trim($serverOutput));
    }

    private function readAvailableOutput(array $pipes): string
    {
        $output = '';
        foreach ([1, 2] as $pipe) {
            $chunk = stream_get_contents($pipes[$pipe]);
            if ($chunk === false) {
                self::fail('Could not read Apache process output.');
            }
            $output .= $chunk;
        }

        return $output;
    }
}
