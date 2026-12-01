<?php

declare(strict_types=1);

namespace ActivityPhpTest\Server;

use ActivityPhp\Server\Helper;
use ActivityPhpTest\Helpers\InternalTestCase;
use Exception;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

#[CoversClass(Helper::class)]
final class HelperTest extends InternalTestCase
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
     * @throws Exception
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
