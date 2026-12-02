<?php declare(strict_types=1);

namespace ActivityPhpTest\Type\Extended\Activity;

use ActivityPhp\Type;
use ActivityPhp\Type\Extended\Activity\Add;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Add::class)]
class AddTest extends TestCase
{
    public static function demoDataProvider(): array
    {
        return [
            'example12' => [
                <<<'JSON'
{

  "@context": "https://www.w3.org/ns/activitystreams",
  "summary": "Sally added an object",
  "type": "Add",
  "actor": {
    "type": "Person",
    "name": "Sally"
  },
  "object": "http://example.org/abc"
}

JSON
                ,

            ],
            'example13' => [
                <<<'JSON'
{
  "@context": "https://www.w3.org/ns/activitystreams",
  "summary": "Sally added a picture of her cat to her cat picture collection",
"type": "Add",
  "actor": {
    "type": "Person",
    "name": "Sally"
  },
  "object": {
    "type": "Image",
    "name": "A picture of my cat",
    "url": "http://example.org/img/cat.png"
  },
  "origin": {
    "type": "Collection",
    "name": "Camera Roll"
  },
  "target": {
    "type": "Collection",
    "name": "My Cat Pictures"
  }
}
JSON
                ,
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
