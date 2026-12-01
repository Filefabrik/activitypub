<?php

namespace ActivityPhpTest\Server\Cache;

use ActivityPhp\Server;
use ActivityPhp\Server\Cache\CacheHelper;
use ActivityPhpTest\Helpers\InternalTestCase;
use Exception;
use PHPUnit\Framework\Attributes\CoversClass;
use Psr\Log\NullLogger;
use stdClass;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use TypeError;

/*
 * These scenarios are around server caching
 */
#[CoversClass(CacheHelper::class)]
final class CacheHelperTest extends InternalTestCase
{
    /**
     * Check that an actor is cached
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function testActorCacheSet(): void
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
                'enabled' => true,
            ],
        ]);

        $server->actor('bob@localhost:8000');
        $actor = $server->actor('bob@localhost:8000');

        // Assert no public key is set
        self::assertFalse(
            $actor->getPublicKeyPem(),
        );
    }

    /**
     * Check that cache->set is working with an array driver
     * given with a string parameter.
     *
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function testCacheArrayDriverAsString(): void
    {
        $server = new Server([
            'cache' => [
                'pool' => ArrayAdapter::class,
            ],
        ]);

        CacheHelper::set('123456789', 'testValue');

        self::assertEquals(
            'testValue',
            CacheHelper::get('123456789'),
        );
    }

    /**
     * Check that cache->set is working with an array driver
     * given with an instantiated pool
     *
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function testCacheArrayDriverAsInstanciatedPool(): void
    {
        new Server([
            'cache' => [
                'pool' => new ArrayAdapter(),
            ],
        ]);

        CacheHelper::set('12345678', 'testValue');

        self::assertEquals(
            'testValue',
            CacheHelper::get('12345678'),
        );
    }

    /**
     * Check that cache configuration is throwing an exception if
     * given pool driver is not Psr\Cache compliant
     *
     * @throws Exception
     */
    public function testCacheMustBePsrCacheCompliant(): void
    {
        $this->expectException(TypeError::class);

        $server = new Server([
            'cache' => [
                'pool' => new stdClass(),
            ],
        ]);
    }

    /**
     * Check that cache configuration is throwing an exception if
     * given configuration does not satisfy requirements
     *
     * @throws Exception
     */
    public function testCacheInstanciationFailedForRequirements(): void
    {
        $this->expectException(TypeError::class);

        $server = new Server([
            'cache' => [
                'pool' => 123,
            ],
        ]);
    }
}
