<?php

namespace ActivityPhpTest\Type;

use ActivityPhp\Server;
use ActivityPhp\Type;
use ActivityPhp\Type\Dialect;
use ActivityPhpTest\Helpers\InternalTestCase;
use Exception;
use PHPUnit\Framework\Attributes\CoversClass;
use Psr\Log\NullLogger;

/*
 * These scenarios are around dialects loading
 */
#[CoversClass(Dialect::class)]
final class ServerDialectTest extends InternalTestCase
{
    /**
     * Check that a dialect can be defined from server configuration
     *
     * @throws Exception
     */
    public function testDialectsServerLoading(): void
    {
        $dialect = [
            'Person'        => ['featured'],
            'Group'         => ['featured'],
            'PropertyValue' => ['value'],
        ];

        new Server([
            'dialects' => [
                'mydialect' => $dialect,
            ],
            'logger'   => [
                'driver' => NullLogger::class,
            ],
            'cache'    => [
                'enabled' => false,
            ],
        ]);

        $prop   = Type::create('PropertyValue', ['value' => 1]);
        $person = Type::create('Person', ['featured' => 2]);
        $group  = Type::create('Group', ['featured' => 3]);

        self::assertEquals(1, $prop->getValue());

        self::assertEquals(2, $person->getFeatured());
        self::assertEquals(3, $group->getFeatured());
    }
}
