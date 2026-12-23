<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

abstract class PhpApiTestCase extends TestCase
{
    protected function assertPhpApiAvailable(string $type, string $symbol, bool $available): void
    {
        self::assertTrue(
            $available,
            sprintf(
                'Required PHP %s %s is unavailable',
                $type,
                $symbol,
            ),
        );
    }
}
