<?php

declare(strict_types=1);

require_once __DIR__ . '/PhpApiTestCase.php';

final class ImageTest extends PhpApiTestCase
{
    public function testGetimagesizeFunctionExists(): void
    {
        $this->assertPhpApiAvailable('function', 'getimagesize()', function_exists('getimagesize'));
    }

    public function testImagecreatefromjpegFunctionExists(): void
    {
        $this->assertPhpApiAvailable('function', 'imagecreatefromjpeg()', function_exists('imagecreatefromjpeg'));
    }

    public function testImagecreatefrompngFunctionExists(): void
    {
        $this->assertPhpApiAvailable('function', 'imagecreatefrompng()', function_exists('imagecreatefrompng'));
    }

    public function testImagecreatetruecolorFunctionExists(): void
    {
        $this->assertPhpApiAvailable('function', 'imagecreatetruecolor()', function_exists('imagecreatetruecolor'));
    }

    public function testImagecopyresampledFunctionExists(): void
    {
        $this->assertPhpApiAvailable('function', 'imagecopyresampled()', function_exists('imagecopyresampled'));
    }

    public function testImagejpegFunctionExists(): void
    {
        $this->assertPhpApiAvailable('function', 'imagejpeg()', function_exists('imagejpeg'));
    }

    public function testImagepngFunctionExists(): void
    {
        $this->assertPhpApiAvailable('function', 'imagepng()', function_exists('imagepng'));
    }

    public function testImageflipFunctionExists(): void
    {
        $this->assertPhpApiAvailable('function', 'imageflip()', function_exists('imageflip'));
    }

    public function testImagerotateFunctionExists(): void
    {
        $this->assertPhpApiAvailable('function', 'imagerotate()', function_exists('imagerotate'));
    }
}
