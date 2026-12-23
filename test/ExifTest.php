<?php

declare(strict_types=1);

require_once __DIR__ . '/PhpApiTestCase.php';

final class ExifTest extends PhpApiTestCase
{
    public function testExifReadDataFunctionExists(): void
    {
        $this->assertPhpApiAvailable('function', 'exif_read_data()', function_exists('exif_read_data'));
    }
}
