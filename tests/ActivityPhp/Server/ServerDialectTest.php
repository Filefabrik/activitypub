<?php

namespace ActivityPhpTest\Server;

use ActivityPhp\Server;
use ActivityPhp\Type;
use Exception;
use PHPUnit\Framework\TestCase;

/*
 * These scenarios are around dialects loading
 */
final class ServerDialectTest extends TestCase
{
    /**
     * Check that a dialect can be defined from server configuration
     *
     * @throws Exception
     */
    public function testDialectsServerLoading()
    {
        $dialect = [
            'Person'        => ['featured'],
            'PropertyValue' => ['value'],
        ];

        $server = new Server([
            'dialects' => [
                'mydialect' => $dialect,
            ],
            'logger'   => [
                'driver' => '\Psr\Log\NullLogger',
            ],
            'cache'    => [
                'enabled' => false,
            ],
        ]);

        $prop   = Type::create('PropertyValue', ['value' => 1]);
        $person = Type::create('Person', ['featured' => 2]);

        $this->assertEquals(
            1,
            $prop->getValue(),
        );

        $this->assertEquals(
            2,
            $person->getFeatured(),
        );
    }
}
