<?php

declare(strict_types=1);

require_once __DIR__ . '/PhpApiTestCase.php';

final class MysqliTest extends PhpApiTestCase
{
    public function testMysqliClassExists(): void
    {
        $this->assertPhpApiAvailable('class', \mysqli::class, class_exists(\mysqli::class));
    }

    public function testMysqliStatementClassExists(): void
    {
        $this->assertPhpApiAvailable('class', \mysqli_stmt::class, class_exists(\mysqli_stmt::class));
    }
}
