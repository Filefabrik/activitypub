<?php

namespace ActivityPhpTest;

use ActivityPhp\Version;
use PHPUnit\Framework\TestCase;

/**
 * Tests ActivityPhp\Version
 */
final class VersionTest extends TestCase
{
    public function testGetVersion()
    {
        // PHPUnit >= 9
        if (method_exists($this, 'assertMatchesRegularExpression')) {
            $this->assertMatchesRegularExpression(
                '/\d.1\d.\d/',
                Version::getVersion(),
            );
            // PHPUnit < 9
        } else {
            $this->assertRegExp(
                '/\d.1\d.\d/',
                Version::getVersion(),
            );
        }
    }
}
