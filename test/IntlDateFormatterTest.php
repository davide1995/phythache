<?php

declare(strict_types=1);

require_once __DIR__ . '/PhpApiTestCase.php';

final class IntlDateFormatterTest extends PhpApiTestCase
{
    public function testIntlDateFormatterClassExists(): void
    {
        $this->assertPhpApiAvailable(
            'class',
            \IntlDateFormatter::class,
            class_exists(\IntlDateFormatter::class),
        );
    }
}
