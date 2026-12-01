<?php

namespace ActivityPhpTest\Server;

use ActivityPhp\Server;
use ActivityPhp\Server\Actor;
use ActivityPhpTest\Helpers\InternalTestCase;
use Exception;
use PHPUnit\Framework\Attributes\CoversClass;
use Psr\Log\NullLogger;

/*
 * These scenarios are around server side actor instance
 */
#[CoversClass(Actor::class)]
final class ActorTest extends InternalTestCase
{
    /**
     * Check that an actor has no public key
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function testActorWithNoPublicKeyPem(): void
    {
        $server = new Server([
            'instance' => [
                'host'      => 'localhost',
                'port'      => 8000,
                'debug'     => true,
                'actorPath' => '/accounts/<handle>',
            ],
            'logger'   => [
                'driver' => NullLogger::class,
            ],
            'cache'    => [
                'enabled' => false,
            ],
        ]);

        $actor = $server->actor('bob@localhost:8000');

        // Assert no public is set
        self::assertFalse($actor->getPublicKeyPem());
    }
}
