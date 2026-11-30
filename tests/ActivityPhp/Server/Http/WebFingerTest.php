<?php

namespace ActivityPhpTest\Server\Http;

use ActivityPhp\Server;
use ActivityPhp\Server\Http\WebFinger;
use ActivityPhp\Type\Ontology\Mastodon;
use ActivityPhp\Type\Ontology\MastodonExtended;
use ActivityPhpTest\Helpers\InternalTestCase;
use Exception;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use Psr\Log\NullLogger;

#[CoversClass(WebFinger::class)]
final class WebFingerTest extends InternalTestCase
{
    /**
     * Valid scenarios provider
     */
    public static function getSuccessScenarios(): array
    {
        $sample = [
            'subject' => 'acct:bob@localhost:8000',
            'aliases' => [
                'http//localhost:8000/accounts/bob',
            ],
            'links'   => [
                [
                    'rel'  => 'self',
                    'type' => 'application/activity+json',
                    'href' => 'http://localhost:8000/accounts/bob',
                ],
            ],
        ];

        # handle / method / expected
        return [
            ['bob@localhost:8000', 'toArray', $sample], # toArray()
            ['bob@localhost:8000', 'getProfileId', $sample['links'][0]['href']], # getProfileId()
            ['bob@localhost:8000', 'getHandle', substr($sample['subject'], 5)], # getHandle()
            ['bob@localhost:8000', 'getSubject', $sample['subject']], # getSubject()
            ['bob@localhost:8000', 'getAliases', $sample['aliases']], # getAliases()
            ['bob@localhost:8000', 'getLinks', $sample['links']], # getLinks()
            ['http://localhost:8000/accounts/bob', 'toArray', $sample], # toArray() with an ActivityPhp profile id
        ];
    }

    /**
     * Exception scenarios provider
     */
    public static function getFailingScenarios(): array
    {
        $sample = [
            'subject' => 'acct:bob@localhost:8000',
            'aliases' => [
                'http//localhost:8000/accounts/bob',
            ],
            'links'   => [
                [
                    'rel'  => 'self',
                    'type' => 'application/activity+json',
                    'href' => 'http://localhost:8000/accounts/bob',
                ],
            ],
        ];

        return [
            ['bob@localhost:9000', 'toArray', $sample],
            # Bad host with an Handle
            ['bob', 'toArray', $sample],
            # Malformed handle
            ['http://localhost:9000/accounts/bob', 'toArray', $sample],
            # Bad port with an AS id
            ['http//localhost:8000/accounts/bob', 'toArray', $sample],
            # Bad scheme
            ['bob-subject-array@localhost:8000', 'toArray', $sample],
            # Bad response from server (Subject is an array)
            ['bob-malformed-aliases@localhost:8000', 'toArray', $sample],
            # Bad response from server (Aliases must be string[])
            ['bob-missing-links@localhost:8000', 'toArray', $sample],
            # Bad response from server (links key is not defined)
            ['bob-links-arrays@localhost:8000', 'toArray', $sample],
            # Bad response from server (links is an array of arrays)
            ['bob-links-missing-rel@localhost:8000', 'toArray', $sample],
            # Bad response from server (links key must contain a rel key)
            ['bob-404-profile@localhost:8000', 'toArray', $sample],
            # Bad response from server (404 Not found)

            ['http://localhost:8000/accounts/empty-profile', 'toArray', $sample],
            # Bad response from server (ActivityPhp profile is empty)
            ['http://localhost:8000/accounts/missing-property', 'toArray', $sample],
            # Bad response from server (Missing preferredUsername)
        ];
    }

    /**
     * Scenarios which throw an Exception
     */
    public static function getFailingInstanceScenarios(): array
    {
        # data
        return [
            [
                [
                    'subject' => ['acct:bob@localhost:8000'],
                    'aliases' => [
                        'http//localhost:8000/accounts/bob',
                    ],
                    'links'   => [
                        [
                            'rel'  => 'self',
                            'type' => 'application/activity+json',
                            'href' => 'http://localhost:8000/accounts/bob',
                        ],
                    ],
                ],
            ], # Malformed subject
            [
                [
                    'subject' => 'acct:bob@localhost:8000',
                    'aliases' => [
                        ['http//localhost:8000/accounts/bob'],
                    ],
                    'links'   => [
                        [
                            'rel'  => 'self',
                            'type' => 'application/activity+json',
                            'href' => 'http://localhost:8000/accounts/bob',
                        ],
                    ],
                ],
            ], # Malformed aliases
            [
                [
                    'subject' => 'acct:bob@localhost:8000',
                    'aliases' => [
                        'http//localhost:8000/accounts/bob',
                    ],
                    'links'   => [
                        'http://localhost:8000/accounts/bob',
                    ],
                ],
            ], # Malformed links: subelement is not an array
            [
                [
                    'subject' => 'acct:bob@localhost:8000',
                    'aliases' => [
                        'http//localhost:8000/accounts/bob',
                    ],
                    'links'   => [
                        [
                            'type' => 'application/activity+json',
                            'href' => 'http://localhost:8000/accounts/bob',
                        ],
                    ],
                ],
            ], # Malformed links: subelement does not have a rel key

        ];
    }

    /**
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     */
    public function testWebfinger(): void
    {
        $handle = 'filefabrik@phpc.social';
        $server = new Server([
            'ontologies' => [
                'mastodon-ontology'          => Mastodon::class,
                'mastodon-extended-ontology' => MastodonExtended::class,
            ],
            'instance'   => [
                'debug' => true,
            ],
            'logger'     => [
                'driver' => NullLogger::class,
            ],
            'cache'      => [
                'enabled' => false,
            ],
        ]);

        $actor = $server->actor($handle);
        $id    = $actor->get('id');

        // calls
        $webfinger = $actor->webfinger();
        $id        = $actor->get('id');
        self::assertSame('https://phpc.social/users/filefabrik', $id);
    }

    /**
     * Check that all response are valid
     *
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     * @throws Exception
     */
    #[DataProvider('getSuccessScenarios')]
    public function testSuccessScenarios($handle, $method, $expected): void
    {
        $server = new Server([
            'instance' => [
                'debug' => true,
            ],
            'logger'   => [
                'driver' => NullLogger::class,
            ],
            'cache'    => [
                'enabled' => false,
            ],
        ]);

        $webfinger = $server->actor($handle)
                            ->webfinger()
        ;

        // Assert
        self::assertEquals(
            $expected,
            $webfinger->$method(),
        );
    }

    /**
     * Check that all tests are failing
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Psr\Cache\InvalidArgumentException
     * @throws Exception
     * @throws Exception
     */
    #[DataProvider('getFailingScenarios')]
    public function testFailingScenarios($handle, $method, $expected): void
    {
        $this->expectException(Exception::class);

        $server = new Server([
            'instance' => [
                'debug' => true,
            ],
            'logger'   => [
                'driver' => NullLogger::class,
            ],
            'cache'    => [
                'enabled' => false,
            ],
        ]);

        $server->actor($handle)
               ->webfinger()
        ;
    }

    /**
     * Check that all tests are failing
     */
    #[DataProvider('getFailingInstanceScenarios')]
    public function testFailingInstanceScenarios($data): void
    {
        $this->expectException(Exception::class);

        $webfinger = new WebFinger($data);
    }

    /**
     * Get profile id can return null if webfinger is used for an
     * implementation that does not support ActivityPhp
     */
    public function testEmptyProfileId(): void
    {
        $data = [
            'subject' => 'acct:bob@localhost:8000',
            'aliases' => [
                'http//localhost:8000/accounts/bob',
            ],
            'links'   => [
                [
                    'rel'  => 'self',
                    'type' => 'application/ld+json',
                    'href' => 'http://localhost:8000/accounts/bob',
                ],
            ],
        ];

        $webfinger = new WebFinger($data);

        // Assert
        self::assertEquals(
            null,
            $webfinger->getProfileId(),
        );
    }
}
