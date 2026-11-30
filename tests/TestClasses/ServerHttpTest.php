<?php

namespace ActivityPhpTest\TestClasses;

use ActivityPhp\Server;
use ActivityPhpTest\Helpers\InternalTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use Psr\Log\NullLogger;

#[CoversClass(Server::class)]
final class ServerHttpTest extends InternalTestCase
{
    /**
     * @throws \Exception
     */
    public function testDefaultUserAgent(): void
    {
        new Server([
            'logger'   => [
                'driver' => NullLogger::class,
            ],
            'cache'    => [
                'enabled' => false,
            ],
            'http'     => [],
            'instance' => [
                'host' => 'custom.federated',
            ],
        ]);

        //

        $agent = Server::server()
                       ->config('http.agent')
        ;

        self::assertMatchesRegularExpression(
            '/ActivityPhp\/\d.1\d.\d \(\+https:\/\/custom.federated\)/',
            $agent,
        );
    }

    /**
     * @throws \Exception
     */
    public function testUserAgentCustomization(): void
    {
        $server = new Server([
            'logger'   => [
                'driver' => NullLogger::class,
            ],
            'cache'    => [
                'enabled' => false,
            ],
            'http'     => [
                'agent' => 'MyUserAgent',
            ],
            'instance' => [
                'host' => 'custom.federated',
            ],
        ]);

        self::assertEquals(
            'MyUserAgent',
            Server::server()
                  ->config('http.agent'),
        );
    }
}
