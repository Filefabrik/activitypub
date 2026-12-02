<?php

declare(strict_types=1);

namespace ActivityPhpTest\Type\Core;

use ActivityPhp\Type;
use ActivityPhp\Type\Core\Collection;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Collection::class)]
final class CollectionTest extends TestCase
{
    public static function demoDataProvider(): array
    {
        return [
            'example5' => [
                <<<'JSON'
                    {

                      "@context": "https://www.w3.org/ns/activitystreams",
                      "summary": "Sally's notes",
                      "type": "Collection",
                      "totalItems": 2,
                      "items": [
                        {
                          "type": "Note",
                          "name": "A Simple Note"
                        },
                        {
                          "type": "Note",
                          "name": "Another Simple Note"
                        }
                      ]

                    }

                    JSON,
            ],

        ];
    }

    /**
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    #[DataProvider('demoDataProvider')]
    public function testProgrammatically($json): void
    {
        $res      = Type::fromJson($json)
                        ->toArray()
        ;
        $pureData = json_decode($json, true);
        self::assertEquals($pureData, $res);
    }
}
