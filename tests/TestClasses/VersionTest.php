<?php

namespace ActivityPhpTest\TestClasses;


use ActivityPhp\Version;
use ActivityPhpTest\Helpers\InternalTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests ActivityPhp\Version
 */
#[CoversClass(Version::class)]
final class VersionTest extends InternalTestCase
{
    /**
     * @throws \Exception
     */
    public function testGetVersion(): void
    {
        self::assertMatchesRegularExpression(
            '/\d.1\d.\d/',
            Version::getVersion(),
        );
    }
}
