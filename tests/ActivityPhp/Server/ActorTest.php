<?php

namespace ActivityPhpTest\Server;

use ActivityPhp\Server;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

/*
 * These scenarios are around server side actor instance
 */
#[CoversClass(Server\Actor::class)]
class ActorTest extends TestCase
{
    /**
     * Check that an actor has no public key
     *
     * @throws \Exception
     */
    public function testActorWithNoPublicKeyPem(): void
    {
        $server = new Server([
            'instance' => [
                'host'  => 'localhost',
                'port'  => 8000,
                'debug' => true,
                'actorPath' => '/accounts/<handle>',
            ],
            'logger'    => [
               'driver' => NullLogger::class
            ],
            'cache' => [
                'enabled' => false,
            ]
        ]);

        $actor = $server->actor('bob@localhost:8000');

        // Assert no public is set
        $this->assertFalse(
            $actor->getPublicKeyPem()
        );
    }
}
