<?php

declare(strict_types=1);

namespace ActivityPhpTest\Strurctural;

use ActivityPhp\Type;
use ActivityPhp\Type\Core\Collection;
use ActivityPhp\Type\Core\IntransitiveActivity;
use ActivityPhp\Type\Extended\Activity\Travel;
use ActivityPhpTest\Helpers\ExampleLoader;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Test that all w3c examples works
 */
#[CoversNothing]
final class StructuralTest extends TestCase
{
    public static function demoDataProvider(): array
    {
        return [
            'example1'   => [ExampleLoader::load(1), Type\Core\ObjectType::class],
            'example2'   => [ExampleLoader::load(2), Type\Core\Link::class],
            'example3'   => [ExampleLoader::load(3), Type\Core\Activity::class],
            'example4'   => [ExampleLoader::load(4), Travel::class],
            'example5'   => [ExampleLoader::load(5), Collection::class],
            'example149' => [ExampleLoader::load(149), Type\Extended\Object\Place::class],
            'example150' => [ExampleLoader::load(150), Type\Extended\Object\Place::class],

        ];
    }

    /**
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    #[DataProvider('demoDataProvider')]
    public function testProgrammatically($json, $instance): void
    {
        $type = Type::fromJson($json);

        self::assertInstanceOf($instance, $type);

        $pureData = json_decode($json, true);
        self::assertEquals($pureData, $type->toArray());
    }
}
