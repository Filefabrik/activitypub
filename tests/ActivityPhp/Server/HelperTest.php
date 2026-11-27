<?php

namespace ActivityPhpTest\Server;

use ActivityPhp\Server\Helper;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Helper::class)]
class HelperTest extends TestCase
{
    /**
     * Test accept headers
     */
    public static function getAcceptHeaderScenarios(): array
    {
        # input / expected
        return [
            [
                'application/ld+json; profile="https://www.w3.org/ns/activitystreams"',
                true,
            ], # Allowed
            ['application/activity+json', true], # Allowed
            ['*/*', true], # Allowed
            ['application/json', false], # Refused
            [
                [
                    'application/ld+json; profile="https://www.w3.org/ns/activitystreams"',
                    'application/json',
                ],
                true,
            ], # Allowed (array input)
            [
                [
                    'application/pdf',
                    'application/json',
                ],
                false,
            ], # Refused (array input)

        ];
    }

    /**
     * @throws \Exception
     */
    #[DataProvider('getAcceptHeaderScenarios')]
    public function testAcceptHeaderScenarios($input, $expected): void
    {
        self::assertEquals(
            $expected,
            Helper::validateAcceptHeader($input),
        );
    }
}
