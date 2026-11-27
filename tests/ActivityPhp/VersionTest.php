<?php

namespace ActivityPhpTest;

use ActivityPhp\Version;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * Tests ActivityPhp\Version
 */
#[CoversClass(Version::class)]
final class VersionTest extends TestCase
{
    /**
     * @throws \Exception
     */
    public function testGetVersion(): void
    {
        $this->assertMatchesRegularExpression(
            '/\d.1\d.\d/',
            Version::getVersion(),
        );
    }
}
