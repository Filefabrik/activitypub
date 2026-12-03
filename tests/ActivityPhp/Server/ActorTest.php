<?php

declare(strict_types=1);

namespace ActivityPhpTest\Server;

use ActivityPhp\Exceptions\ActorExceptionActivityPub;
use ActivityPhp\Exceptions\WebfingerException;
use ActivityPhp\Server;
use ActivityPhp\Server\Actor;
use ActivityPhp\Server\Actor\ActorFactory;
use ActivityPhp\Server\Http\WebFinger;
use ActivityPhp\Type;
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
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function testGet(): void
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
        self::assertSame('bob', $actor->get('preferredUsername'));
    }

    /**
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function testConstructWithUrl(): void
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
        $id     = $server->actor('http://localhost:8000/accounts/bob')
                         ->get()->id;

        self::assertSame('http://localhost:8000/accounts/bob', $id);
    }

    /**
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function testConstructWithNullUrl(): void
    {
        $this->expectException(WebfingerException::class);
        $server         = new Server([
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
        $webfingerArray = [
            'subject' => '',
            'links'   => [
                [
                    'rel'  => 'self',
                    'href' => null,
                    'type' => 'application/activity+json',
                ],
            ],
        ];
        Server\Http\WebFingerFactory::addWebfinger('bob@localhost:8000', WebFinger::fromArray($webfingerArray));

        $id = $server->actor('bob@localhost:8000', false)
                     ->get()->id;

        self::assertSame('http://localhost:8000/accounts/bob', $id);
    }

    /**
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function testWebfinger(): void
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

        $webfinger = $server->actor('bob@localhost:8000')
                            ->webfinger()
        ;
        self::assertSame('acct:bob@localhost:8000', $webfinger->getSubject());
    }

    /**
     * @throws Exception
     */
    public function testGetHandle(): void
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
        ActorFactory::setServer($server);
        $person                    = Type::createActor('Person');
        $person->preferredUsername = 'bob';
        $person->id                = 'http://localhost:8000/accounts/bob';
        self::assertSame('bob@localhost:8000', Actor::getHandle($person));

        $person->id = 'http://localhost/accounts/bob';
        self::assertSame('bob@localhost', Actor::getHandle($person));
    }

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

    /**
     * Check that an actor has no public key
     * todo must be true, but first check the code where the pam cames from
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function testActorWithPublicKeyPem(): void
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

        $serverActor                   = $server->actor('bob@localhost:8000');
        $serverActor->get()->publicKey = ['publicKeyPem' => 'adfadsfa'];
        // Assert no public is set
        $deeperPem = $serverActor->getPublicKeyPem();
        self::assertSame('adfadsfa', $deeperPem);
    }
}
