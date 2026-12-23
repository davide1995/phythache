<?php

declare(strict_types=1);

require_once __DIR__ . '/ApacheModuleTestCase.php';

final class RewriteTest extends ApacheModuleTestCase
{
    public function testApacheRewriteModuleIsLoaded(): void
    {
        $this->assertApacheModuleLoaded('rewrite_module');
    }
}
