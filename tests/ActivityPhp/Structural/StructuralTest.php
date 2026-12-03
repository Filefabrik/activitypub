<?php

declare(strict_types=1);

namespace ActivityPhpTest\Structural;

use ActivityPhp\Type;
use ActivityPhp\Type\Core\Collection;
use ActivityPhp\Type\Core\OrderedCollection;
use ActivityPhp\Type\Extended\Activity\Accept;
use ActivityPhp\Type\Extended\Activity\TentativeAccept;
use ActivityPhp\Type\Extended\Activity\Travel;
use ActivityPhpTest\Helpers\ExampleLoader;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Test that all w3c s works
 */
#[CoversNothing]
final class StructuralTest extends TestCase
{
    public static function demoDataProvider(): array
    {
        return [
            [1, Type\Core\ObjectType::class],
            [2, Type\Core\Link::class],
            [3, Type\Core\Activity::class],
            [4, Travel::class],
            [5, Collection::class],
            [6, OrderedCollection::class],
            [7, Type\Core\CollectionPage::class],
            [8, Type\Core\OrderedCollectionPage::class],
            // 3.1 Activity Types

            [9, Accept::class],
            [10, Accept::class],
            [11, TentativeAccept::class],
            [12, Type\Extended\Activity\Add::class],
            [13, Type\Extended\Activity\Add::class],
            [14, Type\Extended\Activity\Arrive::class],
            [15, Type\Extended\Activity\Create::class],
            [16, Type\Extended\Activity\Delete::class],
            [17, Type\Extended\Activity\Follow::class],
            [18, Type\Extended\Activity\Ignore::class],
            [19, Type\Extended\Activity\Join::class],
            [20, Type\Extended\Activity\Leave::class],
            [21, Type\Extended\Activity\Leave::class],
            [22, Type\Extended\Activity\Like::class],
            // todo special case offer with object
            [23, Type\Extended\Activity\Offer::class],
            [24, Type\Extended\Activity\Invite::class],
            [25, Type\Extended\Activity\Reject::class],
            [26, Type\Extended\Activity\TentativeReject::class],
            [27, Type\Extended\Activity\Remove::class],
            [28, Type\Extended\Activity\Remove::class],
            [29, Type\Extended\Activity\Undo::class],
            [30, Type\Extended\Activity\Update::class],
            [31, Type\Extended\Activity\View::class],

            [32, Type\Extended\Activity\Listen::class],
            [33, Type\Extended\Activity\Read::class],
            [34, Type\Extended\Activity\Move::class],
            [35, Type\Extended\Activity\Travel::class],
            [36, Type\Extended\Activity\Announce::class],
            [37, Type\Extended\Activity\Block::class],
            [38, Type\Extended\Activity\Flag::class],
            [39, Type\Extended\Activity\Dislike::class],
            [40, Type\Extended\Activity\Question::class],
            [41, Type\Extended\Activity\Question::class],

            // 3.2 Actor Types
            [42, Type\Extended\Actor\Application::class],
            [43, Type\Extended\Actor\Group::class],
            [44, Type\Extended\Actor\Organization::class],
            [45, Type\Extended\Actor\Person::class],
            [46, Type\Extended\Actor\Service::class],

            // 3.3 Object and Link Types
            [47, Type\Extended\Object\Relationship::class],
            [48, Type\Extended\Object\Article::class],
            [49, Type\Extended\Object\Document::class],
            [50, Type\Extended\Object\Audio::class],
            [51, Type\Extended\Object\Image::class],
            [52, Type\Extended\Object\Video::class],
            [53, Type\Extended\Object\Note::class],
            [54, Type\Extended\Object\Page::class],
            [55, Type\Extended\Object\Event::class],
            [56, Type\Extended\Object\Place::class],
            [57, Type\Extended\Object\Place::class],
            [58, Type\Extended\Object\Mention::class],
            [59, Type\Extended\Object\Profile::class],
            // todo check Tombstone it contains a Tombstone inside the orderedCollection
            [60, OrderedCollection::class],

            // todo subtypes
            //'49'  => [Loader::load(49), Origin],
            [149, Type\Extended\Object\Place::class],
            [150, Type\Extended\Object\Place::class],

        ];
    }

    public static function propertiesProvider(): array
    {
        return [
            [63, Type\Extended\Activity\Offer::class],
            [64, Type\Extended\Activity\Offer::class],
            [65, Type\Extended\Activity\Offer::class],
            [66, Type\Extended\Object\Note::class],
            [67, Type\Extended\Object\Image::class],
        ];
    }

    /**
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    #[DataProvider('demoDataProvider')]
    public function testProgrammatically($example, $instance): void
    {
        $json = ExampleLoader::load($example);

        $type = Type::fromJson($json);

        self::assertInstanceOf($instance, $type);

        $pureData = json_decode($json, true);
        $values   = $type->toArray();
        self::assertEquals($pureData, $values);
    }

    /**
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    #[DataProvider('propertiesProvider')]
    public function testProperties($example, $instance): void
    {
        $json = ExampleLoader::load($example);

        $type = Type::fromJson($json);

        self::assertInstanceOf($instance, $type);

        $pureData = json_decode($json, true);
        $values   = $type->toArray();
        self::assertEquals($pureData, $values);
    }
}
