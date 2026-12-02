<?php

namespace ActivityPhpTest\Server\Actor;

use ActivityPhp\Server;
use ActivityPhpTest\Helpers\InternalTestCase;
use Exception;
use GuzzleHttp\Psr7\Request;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use Psr\Log\NullLogger;

#[CoversClass(Server\Actor\Outbox::class)]
final class OutboxTest extends InternalTestCase
{
    /**
     * Valid scenarios provider
     */
    public static function getOutboxPostActivities(): array
    {
        # Activities or objects
        return [
            [
                '{
              "@context": ["https://www.w3.org/ns/activitystreams",
                           {"@language": "en"}],
              "type": "Like",
              "actor": "https://dustycloud.org/chris/",
              "name": "Chris liked \'Minimal ActivityPhp update client\'",
              "object": "https://rhiaro.co.uk/2016/05/minimal-activitypub",
              "to": ["https://rhiaro.co.uk/#amy",
                     "https://dustycloud.org/followers",
                     "https://rhiaro.co.uk/followers/"],
              "cc": "https://e14n.com/evan"
            }',
            ], # JSON formatted Like activity
            [
                '{
              "@context": "https://www.w3.org/ns/activitystreams",
              "type": "Note",
              "content": "This is a note",
              "published": "2015-02-10T15:04:55Z",
              "to": ["https://example.org/~john/"],
              "cc": ["https://example.com/~erik/followers",
                     "https://www.w3.org/ns/activitystreams#Public"]
            }',
            ], # JSON formatted Note that should be wrapped into activity

            [
                '{
              "@context": "https://www.w3.org/ns/activitystreams",
              "type": "Note",
              "content": "This is a note",
              "published": "2015-02-10T15:04:55Z",
              "to": ["https://example.org/~john/"],
              "cc": ["https://example.com/~erik/followers",
                     "https://www.w3.org/ns/activitystreams#Public"]
            }',
                'application/ld+json; profile="https://www.w3.org/ns/activitystreams"',
            ], # Accept headers should be accepted

            // ---------------------------------------------------------------------
            // Error scenarios
            // ---------------------------------------------------------------------
            ['bad JSON', 'application/activity+json', 400], # Bad JSON payload should return 400 Bad request
            ['bad JSON', 'text/html,application/xhtml+xml,application/xml', 400], # Accept header MUST be valid
        ];
    }

    /**
     * Check that all response are valid
     *
     * @param string $accept
     * @param int    $code
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    #[DataProvider('getOutboxPostActivities')]
    public function testOutboxPostActivities(
        $payload,
        string $accept = 'application/activity+json',
        int $code = 201,
    ): void {
        $server = new Server([
            'instance' => [
                'debug' => true,
            ],
            'logger'   => [
                'driver' => NullLogger::class,
            ],
            'http'     => [
                'timeout' => 15,
            ],
            'cache'    => [
                'enabled' => false,
            ],
        ]);
        $request = new Request('POST', 'http://localhost:8000', body: $payload)->withHeader('accept', $accept);

        $response = $server->outbox('bob@localhost:8000')
                           ->post($request)
        ;

        // Assert HTTP status code
        self::assertEquals(
            $code,
            $response->getStatusCode(),
        );
    }
}
