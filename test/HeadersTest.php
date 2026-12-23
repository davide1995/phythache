<?php

declare(strict_types=1);

require_once __DIR__ . '/ApacheModuleTestCase.php';

final class HeadersTest extends ApacheModuleTestCase
{
    public function testApacheHeadersModuleIsLoaded(): void
    {
        $this->assertApacheModuleLoaded('headers_module');
    }
}
