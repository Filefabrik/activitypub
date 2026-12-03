<?php

namespace ActivityPhpTest\Type;

use ActivityPhp\Type;
use ActivityPhp\Type\Core\Activity;
use ActivityPhp\Type\Core\Collection;
use ActivityPhp\Type\Core\CollectionPage;
use ActivityPhp\Type\Core\Link;
use ActivityPhp\Type\Core\ObjectType;
use ActivityPhp\Type\Core\OrderedCollection;
use ActivityPhp\Type\Core\OrderedCollectionPage;
use ActivityPhp\Type\Extended\Activity\Create;
use ActivityPhp\Type\Extended\Activity\Like;
use ActivityPhp\Type\Extended\Activity\Offer;
use ActivityPhp\Type\Extended\Activity\Question;
use ActivityPhp\Type\Extended\Actor\Application;
use ActivityPhp\Type\Extended\Actor\Person;
use ActivityPhp\Type\Extended\Object\Document;
use ActivityPhp\Type\Extended\Object\Image;
use ActivityPhp\Type\Extended\Object\Note;
use ActivityPhp\Type\Extended\Object\Place;
use ActivityPhp\Type\Extended\Object\Profile;
use ActivityPhp\Type\Extended\Object\Relationship;
use ActivityPhp\Type\Extended\Object\Tombstone;
use ActivityPhp\Type\Validator;
use ActivityPhpTest\Helpers\InternalTestCase;
use Exception;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

#[CoversClass(Validator::class)]
final class AttributeFormatValidationTest extends InternalTestCase
{
    /**
     * Valid scenarios provider
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public static function getValidAttributesScenarios(): array
    {
        $link  = Type::create([
            'type' => 'Link',
            'href' => 'https://example.com/my-href',
        ]);
        $note  = Type::create([
            'type' => 'Note',
            'name' => "It's a note",
        ]);
        $place = Type::create([
            'type'      => 'Place',
            'name'      => 'Over the Arabian Sea, east of Socotra Island Nature Sanctuary',
            'longitude' => 12.34,
            'latitude'  => 56.78,
            'altitude'  => 90,
            'units'     => 'm',
        ]);

        # TypeClass, property, value
        return [
            ['@context', Place::class, 'https://www.w3.org/ns/activitystreams'],
            # Set @context
            ['accuracy', Place::class, 100],
            # Set accuracy (int)
            ['accuracy', Place::class, 0],
            # Set accuracy (int)
            ['accuracy', Place::class, '0'],
            # Set accuracy (numeric int)
            ['accuracy', Place::class, '0.5'],
            # Set accuracy (numeric float)
            ['actor', Activity::class, 'https://example.com/bob'],
            # Set actor as URL
            [
                'actor',
                Activity::class,
                [
                    'type'    => 'Person',
                    'id'      => 'http://sally.example.org',
                    'summary' => 'Sally',
                ],
            ],
            # Set actor as an Actor type
            [
                'actor',
                Activity::class,
                [
                    'http://joe.example.org',
                    [
                        'type' => 'Person',
                        'id'   => 'http://sally.example.org',
                        'name' => 'Sally',
                    ],
                ],
            ],
            # Set actor as multiple actors, JSON encoded
            ['actor', Activity::class, Type::create('Person', ['name' => 'Sally'])],
            # Set actor as an Actor type
            [
                'actor',
                Activity::class,
                [
                    Type::create('Person', ['name' => 'Sally']),
                    Type::create('Person', ['name' => 'Bob']),
                ],
            ],
            # Set actor as an Actor type

            ['altitude', Place::class, 0.5],
            # Set altitude (float)
            [
                'anyOf',
                Question::class,
                [
                    [
                        'type' => 'Note',
                        'name' => 'Option A',
                    ],
                    [
                        'type' => 'Note',
                        'name' => 'Option B',
                    ],
                ],
            ],
            # Set anyOf choices
            ['attachment', Note::class, []],
            # Set attachment with an empty array
            ['attachment', Note::class, Type::create(['type' => 'Object'])],
            # Set attachment with an Object type
            ['attachment', Note::class, [Type::create(['type' => 'Object'])]],
            # Set attachment with an array of Object types
            [
                'attachment',
                Note::class,
                [
                    [
                        'type'    => 'Image',
                        'content' => 'This is what he looks like.',
                        'url'     => 'http://example.org/cat.jpeg',
                    ],
                ],
            ],
            # Set attachment with an ObjectType
            [
                'attachment',
                Note::class,
                [
                    [
                        'type' => 'Link',
                        'href' => 'http://example.org/cat.jpeg',
                    ],
                ],
            ],
            # Set attachment with a Link
            ['attachment', Note::class, ['http://example.org/cat.jpeg']],
            # Set attachment with an indirect reference
            [
                'attachment',
                ObjectType::class,
                [
                    [
                        'type'    => 'Image',
                        'content' => 'This is what he looks like.',
                        'url'     => 'http://example.org/cat.jpeg',
                    ],
                ],
            ],
            # Set attachment
            [
                'attributedTo',
                Image::class,
                [
                    [
                        'type' => 'Person',
                        'name' => 'Sally',
                        'id'   => 'http://example.org/@sally',
                    ],
                ],
            ],
            # Set attributedTo with an array of persons
            [
                'attributedTo',
                Image::class,
                [
                    'http://sally.example.org',
                    [
                        'type' => 'Person',
                    ],
                ],
            ],
            # Set attributedTo with an array of mixed URL and persons (malformed) todo, is valid
            [
                'attributedTo',
                Image::class,
                [
                    'type' => 'Person',
                    'name' => 'Sally',
                    'id'   => 'http://example.org/@sally',
                ],
            ],
            # Set attributedTo with a single actor
            [
                'attributedTo',
                Image::class,
                [
                    [
                        'type' => 'Person',
                    ],
                ],
            ],
            # Set attributedTo with a missing attribute (Array) is valid
            [
                'attributedTo',
                Image::class,
                [
                    'type' => 'Link',
                    'href' => 'http://joe.example.org',
                ],
            ],
            # Set attributedTo with a Link
            [
                'attributedTo',
                Image::class,
                [
                    'http://sally.example.org',
                    [
                        'type' => 'Person',
                        'name' => 'Sally',
                        'id'   => 'http://example.org/@sally',
                    ],
                ],
            ],
            # Set attributedTo with an array of mixed URL and persons
            ['attributedTo', Note::class, 'https://social.example/alyssa/'],
            # Set attributedTo as an URL

            [
                'audience',
                Note::class,
                [
                    [
                        'type' => 'Person',
                        'name' => 'Sally',
                    ],
                ],
            ],
            # Set audience with an array of persons
            [
                'audience',
                Note::class,
                [
                    'type' => 'Person',
                    'name' => 'Sally',
                ],
            ],
            # Set audience with a single actor
            [
                'audience',
                Note::class,
                [
                    'type' => 'Link',
                    'href' => 'http://joe.example.org',
                ],
            ],
            # Set audience with a Link
            [
                'audience',
                Note::class,
                [
                    'http://sally.example.org',
                    [
                        'type' => 'Person',
                        'name' => 'Sally',
                    ],
                ],
            ],
            # Set audience with an array of mixed URL and persons
            [
                'bcc',
                Offer::class,
                [
                    'http://sally.example.org',
                    [
                        'type' => 'Person',
                        'name' => 'Bob',
                        'url'  => 'http://bob.example.org',
                    ],
                ],
            ],
            # Set bcc with an array of mixed URL and persons
            ['bcc', Offer::class, []],
            # Set bcc with an empty array
            [
                'bto',
                Offer::class,
                [
                    'http://joe.example.org',
                    [
                        'type' => 'Person',
                        'name' => 'Bob',
                        'url'  => 'http://bob.example.org',
                    ],
                ],
            ],
            # Set bto with an array of mixed URL and persons
            ['bto', Offer::class, []],
            # Set bto with an empty array
            [
                'cc',
                Offer::class,
                [
                    'http://sally.example.org',
                    [
                        'type' => 'Person',
                        'name' => 'Bob',
                        'url'  => 'http://bob.example.org',
                    ],
                ],
            ],
            # Set cc with an array of mixed URL and persons
            ['cc', Offer::class, []],
            # Set cc with an empty array
            ['closed', Question::class, '2016-05-10T00:00:00Z'],
            # Set closed as a Datetime
            ['closed', Question::class, true],
            # Set closed as a boolean
            ['closed', Question::class, 'http://bob.example.org'],
            # Set closed as a URL
            [
                'closed',
                Question::class,
                [
                    'type' => 'Object',
                    'name' => 'Bob',
                    'url'  => 'http://bob.example.org',
                ],
            ],
            # Set closed as an object
            [
                'closed',
                Question::class,
                [
                    'type' => 'Link',
                    'href' => 'http://bob.example.org',
                ],
            ],
            # Set closed as Link
            ['content', Note::class, 'http://bob.example.org'],
            # Set content as string
            ['content', Note::class, null],
            # Set content as null
            ['content', Note::class, 'a <b>strong</b> content'],
            # Set content as HTML string
            [
                'contentMap',
                Note::class,
                [
                    'en'      => 'A <em>simple</em> note',
                    'es'      => 'Una nota <em>sencilla</em>',
                    'zh-Hans' => '一段<em>简单的</em>笔记',
                ],
            ],
            # Set a content map
            ['context', ObjectType::class, 'http://bob.example.org'],
            # Set context as a URL
            [
                'context',
                ObjectType::class,
                [
                    'type' => 'Object',
                    'name' => 'Bob',
                    'url'  => 'http://bob.example.org',
                ],
            ],
            # Set context as an object
            [
                'context',
                ObjectType::class,
                [
                    'type' => 'Link',
                    'href' => 'http://bob.example.org',
                ],
            ],
            # Set context as Link

            ['current', Collection::class, 'http://example.org/collection'],
            # Set current as a URL
            [
                'current',
                OrderedCollection::class,
                [
                    'type' => 'Link',
                    'name' => 'Most Recent Items',
                    'href' => 'http://example.org/collection',
                ],
            ],
            # Set current as Link
            ['current', Collection::class, new CollectionPage()],
            # Set current as a CollectionPage

            ['deleted', Tombstone::class, '2016-05-10T00:00:00Z'],
            # Set deleted as a Datetime
            ['describes', Profile::class, new ObjectType()],
            # Set describes as an ObjectType
            ['describes', Profile::class, new Note()],
            # Set describes as a Note

            ['duration', ObjectType::class, 'PT2H'],
            # Set duration as short format
            ['duration', ObjectType::class, 'P5D'],
            # Set duration as short format
            ['duration', Activity::class, 'P5Y0M1DT3H2M12S'],
            # Set duration as long format

            ['endTime', ObjectType::class, '2016-05-10T00:00:00Z'],
            # Set endTime as a Datetime (UTC)
            ['endTime', ObjectType::class, '2015-01-31T06:00:00-08:00'],
            # Set endTime as a Datetime (TZ)

            ['endpoints', Person::class, 'http://sally.example.org/endpoints.json'],
            # Set endpoints as a string
            [
                'endpoints',
                Person::class,
                [
                    'proxyUrl'                   => 'http://example.org/proxy.json',
                    'oauthAuthorizationEndpoint' => 'http://example.org/oauth.json',
                    'oauthTokenEndpoint'         => 'http://example.org/oauth/token.json',
                    'provideClientKey'           => 'http://example.org/provide-client-key.json',
                    'signClientKey'              => 'http://example.org/sign-client-key.json',
                    'sharedInbox'                => 'http://example.org/shared-inbox.json',
                ],
            ],
            # Set endpoints as a mapping

            ['first', Collection::class, 'http://example.org/collection?page=0'],
            # Set first as a URL
            [
                'first',
                OrderedCollection::class,
                [
                    'type' => 'Link',
                    'name' => 'First Page',
                    'href' => 'http://example.org/collection?page=0',
                ],
            ],
            # Set first as Link
            [
                'followers',
                Person::class,
                'https://kenzoishii.example.com/followers.json',
            ],
            # Set followers as link
            ['followers', Person::class, new Collection()],
            # Set followers as collection
            ['followers', Person::class, new OrderedCollection()],
            # Set followers as OrderedCollection
            [
                'following',
                Person::class,
                'https://kenzoishii.example.com/following.json',
            ],
            # Set following as link
            ['following', Person::class, new Collection()],
            # Set following as collection
            ['following', Person::class, new OrderedCollection()],
            # Set following as OrderedCollection

            ['formerType', Tombstone::class, new Note()],
            # Set formerType as an Note
            ['formerType', Tombstone::class, ['type' => 'Video']],
            # Set formerType as an Video array
            ['formerType', Tombstone::class, Type::create('Video')],
            # Set formerType as an Video type

            ['generator', ObjectType::class, new Person()],
            # Set generator as a Person
            ['generator', Note::class, ['type' => 'Application']],
            # Set generator as an Application string
            ['generator', Note::class, 'http://example.org/generator'],
            # Set generator as URL
            [
                'generator',
                Note::class,
                [
                    'type' => 'Link',
                    'href' => 'http://example.org/generator',
                ],
            ],
            # Set generator as Link
            ['height', Link::class, 42],
            # Set height

            ['href', Link::class, 'http://example.org/generator'],
            # Set href

            ['hreflang', Link::class, 'i-navajo'],
            # Set hreflang irregular
            ['hreflang', Link::class, 'en-GB'],
            # Set hreflang lang+region
            ['hreflang', Link::class, 'fr'],
            # Set hreflang lang
            ['hreflang', Link::class, 'mn-Cyrl-MN'],
            # Set hreflang case
            ['hreflang', Link::class, 'mN-cYrL-Mn'],
            # Set hreflang icase

            [
                'icon',
                Note::class,
                [
                    'type' => 'Image',
                    'name' => 'Note icon',
                    'url'  => 'http://example.org/note.png',
                ],
            ],
            # Set icon as  an Image
            [
                'icon',
                Note::class,
                [
                    [
                        'type'    => 'Image',
                        'summary' => 'Note (16x16)',
                        'url'     => 'http://example.org/note1.png',
                    ],
                    [
                        'type'    => 'Image',
                        'summary' => 'Note (32x32)',
                        'url'     => 'http://example.org/note2.png',
                    ],
                ],
            ],
            # Set icon as an array of Image's
            [
                'icon',
                Note::class,
                [
                    'type' => 'Link',
                    'href' => 'http://example.org/icon',
                ],
            ],
            # Set icon as Link
            ['icon', Note::class, 'http://example.org/icon'],

            # Set icon as an array of string URL
            [
                'id',
                Activity::class,
                'tag:my.example.org,2019-02-19:objectId=881223083:objectType=Status',
            ],
            # Set id as a OStatus tag
            [
                'image',
                Note::class,
                [
                    'type' => 'Image',
                    'name' => 'A Cat',
                    'url'  => 'http://example.org/cat.png',
                ],
            ],
            # Set image as  an Image
            [
                'image',
                Note::class,
                [
                    [
                        'type' => 'Image',
                        'name' => 'Cat 1',
                        'url'  => 'http://example.org/cat1.png',
                    ],
                    [
                        'type' => 'Image',
                        'name' => 'Cat 2',
                        'url'  => 'http://example.org/cat2.png',
                    ],
                ],
            ],
            # Set image as an array of Image's
            [
                'image',
                Note::class,
                [
                    'type' => 'Link',
                    'href' => 'http://example.org/image',
                ],
            ],
            # Set image as Link

            ['inbox', Person::class, 'http://example.org/name/inbox'],
            # Set inbox as an URL
            ['inbox', Person::class, new OrderedCollection()],
            # Set inbox as an OrderedCollection
            ['inbox', Application::class, new OrderedCollectionPage()],
            # Set inbox as an OrderedCollectionPage

            ['inReplyTo', ObjectType::class, null],
            # Set inReplyTo as a NULL value
            ['inReplyTo', ObjectType::class, 'http://example.org/collection'],
            # Set inReplyTo as URL
            [
                'inReplyTo',
                ObjectType::class,
                [
                    'type' => 'Link',
                    'href' => 'http://example.org/image',
                ],
            ],
            # Set inReplyTo as Link
            ['inReplyTo', ObjectType::class, new ObjectType()],
            # Set inReplyTo as ObjectType

            ['instrument', Activity::class, 'https://example.com/bob'],
            # Set instrument as URL
            [
                'instrument',
                Activity::class,
                [
                    'type'    => 'Person',
                    'id'      => 'http://sally.example.org',
                    'summary' => 'Sally',
                ],
            ],
            # Set instrument as an instrument type, JSON encoded
            [
                'instrument',
                Activity::class,
                [
                    'http://joe.example.org',
                    [
                        'type' => 'Person',
                        'id'   => 'http://sally.example.org',
                        'name' => 'Sally',
                    ],
                ],
            ],
            # Set instrument as multiple instruments, JSON encoded

            ['items', Collection::class, []],
            # Set items as an empty array
            ['items', Collection::class, $link],
            # Set items as a link
            ['items', Collection::class, 'http://example.org/collection'],
            # Set items as a URL
            [
                'items',
                Collection::class,
                [
                    [
                        'type' => 'Note',
                        'name' => 'Reminder for Going-Away Party',
                    ],
                    [
                        'type' => 'Note',
                        'name' => 'Meeting 2016-11-17',
                    ],
                ],
            ],
            # Set items as a list, JSON encoded
            ['items', Collection::class, [$note, $note]],
            # Set items as a list, Array encoded

            ['last', Collection::class, 'http://example.org/collection?page=1'],
            # Set last as a URL
            [
                'last',
                OrderedCollection::class,
                [
                    'type' => 'Link',
                    'name' => 'Last page',
                    'href' => 'http://example.org/collection?page=1',
                ],
            ],
            # Set last as Link
            ['last', Collection::class, new CollectionPage()],
            # Set last as a CollectionPage

            ['latitude', Place::class, 42],
            # Set latitude as an integer
            ['latitude', Place::class, -42.6],
            # Set latitude as a float number

            [
                'liked',
                Person::class,
                'https://kenzoishii.example.com/liked.json',
            ],
            # Set liked as link
            ['liked', Person::class, new Collection()],
            # Set liked as collection
            ['liked', Person::class, new OrderedCollection()],
            # Set liked as OrderedCollection

            ['location', ObjectType::class, $place],
            # Set location with a place
            ['location', ObjectType::class, $link],
            # Set location with a Link
            ['location', ObjectType::class, 'http://example.org/location'],
            # Set location with a URL

            ['longitude', Place::class, 92],
            # Set longitude as an integer
            ['longitude', Place::class, -92.6],
            # Set longitude as a float number

            ['mediaType', Link::class, null],
            # Set mediaType as null
            ['mediaType', Link::class, 'application/pdf'],
            # Set mediaType on a Link
            ['mediaType', ObjectType::class, 'multipart/form-data'],
            # Set mediaType on an ObjectType
            ['mediaType', ObjectType::class, 'application/xhtml+xml'],
            # Set mediaType
            ['mediaType', ObjectType::class, 'application/*'],
            # Set mediaType
            ['mediaType', ObjectType::class, 'application/octet-stream'],
            # Set mediaType
            ['mediaType', ObjectType::class, 'application/vnd.mspowerpoint'],
            # Set mediaType

            ['name', ObjectType::class, 'Bob'],
            # Set name with a simple string
            ['name', ObjectType::class, null],
            # Set name with a null value
            ['name', ObjectType::class, ''],
            # Set name with an empty string
            ['name', ObjectType::class, "Bob 123 !:.,\\/"],
            # Set name with words, digits and special characters
            ['name', ObjectType::class, "Bob ;§&~|=[][]*-+/%$^@#\"'"],
            # Set name with words, digits and special characters
            ['name', Link::class, "Bob ;§&~|=[][]*-+/%$^@#\"'"],
            # Set name with words, digits and special characters on a Link

            [
                'nameMap',
                Link::class,
                [
                    'en'      => "Bob ;§&~|=[][]*-+/%$^@#\"\'",
                    'es'      => 'Una nota sencilla',
                    'zh-Hans' => '一段简单的笔记',
                ],
            ],
            # Set nameMap with words, digits and special characters on a Link

            [
                'next',
                CollectionPage::class,
                [
                    'type' => 'Link',
                    'name' => 'Next Page',
                    'href' => 'http://example.org/collection?page=2',
                ],
            ],
            # Set next as a Link
            ['next', CollectionPage::class, 'http://example.org/collection?page=2'],
            # Set next as a URL
            ['next', CollectionPage::class, new CollectionPage()],
            # Set next as a CollectionPage

            ['object', Activity::class, 'http://example.org/object'],
            # Set object as URL
            [
                'object',
                Relationship::class,
                [
                    'type' => 'Link',
                    'href' => 'http://example.org/image',
                ],
            ],
            # Set object as Link
            ['object', Activity::class, new ObjectType()],
            # Set object as ObjectType
            [
                'object',
                Activity::class,
                [
                    'http://example.org/posts/1',
                    [
                        'type'    => 'Note',
                        'name'    => 'A simple note',
                        'content' => 'A simple note',
                    ],
                ],
            ],
            # Set object as a collection of object
            [
                'object',
                Activity::class,
                'tag:my.example.org,2019-02-19:objectId=881223083:objectType=Status',
            ],
            # Set object as OStatus tag
            [
                'oneOf',
                Question::class,
                [
                    [
                        'type' => 'Note',
                        'name' => 'Option A',
                    ],
                    [
                        'type' => 'Note',
                        'name' => 'Option B',
                    ],
                ],
            ],
            # Set oneOf choices

            ['orderedItems', Collection::class, []],
            # Set orderedItems as an empty array
            ['orderedItems', OrderedCollection::class, $link],
            # Set orderedItems as a link
            [
                'orderedItems',
                OrderedCollection::class,
                [
                    [
                        'type' => 'Note',
                        'name' => 'Reminder for Going-Away Party',
                    ],
                    [
                        'type' => 'Note',
                        'name' => 'Meeting 2016-11-17',
                    ],
                ],
            ],
            # Set orderedItems as a list, JSON encoded
            ['orderedItems', OrderedCollection::class, [$note, $note]],
            # Set orderedItems as a list, Array encoded

            ['origin', Activity::class, 'http://example.org/origin'],
            # Set origin as URL
            [
                'origin',
                Like::class,
                [
                    'type' => 'Link',
                    'href' => 'http://example.org/image',
                ],
            ],
            # Set origin as Link
            ['origin', Create::class, new ObjectType()],
            # Set origin as ObjectType

            ['outbox', Person::class, new OrderedCollection()],
            # Set outbox as an OrderedCollection
            ['outbox', Application::class, new OrderedCollectionPage()],
            # Set outbox as an OrderedCollectionPage

            ['partOf', CollectionPage::class, 'http://example.org/collection'],
            # Set partOf as URL
            [
                'partOf',
                CollectionPage::class,
                [
                    'type' => 'Link',
                    'href' => 'http://example.org/image',
                ],
            ],
            # Set partOf as Link
            ['partOf', CollectionPage::class, new Collection()],
            # Set partOf as Collection

            ['preview', Link::class, 'http://example.org/collection'],
            # Set preview as URL
            [
                'preview',
                ObjectType::class,
                [
                    'type' => 'Link',
                    'href' => 'http://example.org/image',
                ],
            ],
            # Set preview as Link
            ['preview', ObjectType::class, new ObjectType()],
            # Set preview as ObjectType

            ['preferredUsername', Person::class, 'My Name'],
            # Set preferredUsername as a string

            [
                'prev',
                CollectionPage::class,
                [
                    'type' => 'Link',
                    'name' => 'Prev Page',
                    'href' => 'http://example.org/collection?page=1',
                ],
            ],
            # Set prev as a Link
            ['prev', CollectionPage::class, 'http://example.org/collection?page=1'],
            # Set prev as a URL
            ['prev', CollectionPage::class, new CollectionPage()],
            # Set prev as a CollectionPage

            ['published', ObjectType::class, '2016-05-10T00:00:00Z'],
            # Set published as a Datetime (UTC)
            ['published', ObjectType::class, '2015-01-31T06:00:00-08:00'],
            # Set published as a Datetime (TZ)

            ['radius', Place::class, 0],
            # Set radius as an integer
            ['radius', Place::class, 42],
            # Set radius as an integer
            ['radius', Place::class, 42.6],
            # Set radius as a float number

            ['rel', Link::class, ['canonical', 'preview']],
            # Set rel as an array
            ['rel', Link::class, 'alternate'],
            # Set rel as a string

            ['replies', ObjectType::class, 'http://example.org/collection?page=1'],
            # Set replies as a URL
            ['replies', ObjectType::class, new Collection()],
            # Set replies as a Collection
            ['replies', ObjectType::class, $link],
            # Set replies as a Link
            [
                'replies',
                CollectionPage::class,
                [
                    'type' => 'Link',
                    'name' => 'Collection of replies',
                    'href' => 'http://example.org/replies',
                ],
            ],
            # Set replies as a Link

            ['result', Activity::class, 'http://example.org/result'],
            # Set result as URL
            [
                'result',
                Like::class,
                [
                    'type' => 'Link',
                    'href' => 'http://example.org/image',
                ],
            ],
            # Set result as Link
            ['result', Create::class, new ObjectType()],
            # Set result as ObjectType

            [
                'source',
                ObjectType::class,
                [
                    'content'   => 'I *really* like strawberries!',
                    'mediaType' => 'text/markdown',
                ],
            ],
            # Set source as a string object
            [
                'source',
                Note::class,
                [
                    'content'   => 'I *really* like strawberries!',
                    'mediaType' => 'text/markdown',
                ],
            ],
            # Set source as an array

            ['startIndex', OrderedCollectionPage::class, 0],
            # Set startIndex as 0
            ['startIndex', OrderedCollectionPage::class, 42],
            # Set startIndex as 42

            ['startTime', ObjectType::class, '2016-05-10T00:00:00Z'],
            # Set startTime as a Datetime (UTC)
            ['startTime', ObjectType::class, '2015-01-31T06:00:00-08:00'],
            # Set startTime as a Datetime (TZ)

            ['streams', Application::class, []],
            # Set streams as array (@todo should be better implemented, an array of Collection)

            ['subject', Relationship::class, 'http://example.org/collection?page=1'],
            # Set subject as a URL
            ['subject', Relationship::class, new ObjectType()],
            # Set subject as a ObjectType
            ['subject', Relationship::class, $link],
            # Set subject as a Link
            [
                'subject',
                Relationship::class,
                [
                    'type' => 'Link',
                    'name' => 'Collection of subject',
                    'href' => 'http://example.org/subject',
                ],
            ],
            # Set subject as a Link

            ['summary', Application::class, 'A simple <em>note</em>'],
            # Set summary as a string
            [
                'summaryMap',
                Application::class,
                [
                    'en'      => 'A simple <em>note</em>',
                    'es'      => 'Una <em>nota</em> sencilla',
                    'zh-Hans' => '一段<em>简单的</em>笔记',
                ],
            ],
            # Set summaryMap as a map

            [
                'tag',
                Note::class,
                [
                    [
                        'type' => 'Image',
                        'url'  => 'http://example.org/tag',
                    ],
                ],
            ],
            # Set tag with an ObjectType
            [
                'tag',
                Note::class,
                [
                    [
                        'type' => 'Link',
                        'href' => 'http://example.org/tag',
                    ],
                ],
            ],
            # Set tag with an Link
            ['tag', Note::class, ['http://example.org/tag']],
            # Set tag with an indirect reference
            [
                'tag',
                ObjectType::class,
                [
                    [
                        'type' => 'Object',
                        'url'  => 'http://example.org/tag',
                    ],
                ],
            ],
            # Set tag

            ['target', Activity::class, 'https://example.com/bob'],
            # Set target as URL
            [
                'target',
                Activity::class,
                [
                    'type'    => 'Person',
                    'id'      => 'http://sally.example.org',
                    'summary' => 'Sally',
                ],
            ],
            # Set target as an target type, JSON encoded
            [
                'target',
                Activity::class,
                [
                    'http://joe.example.org',
                    [
                        'type' => 'Person',
                        'id'   => 'http://sally.example.org',
                        'name' => 'Sally',
                    ],
                ],
            ],
            # Set target as multiple targets, JSON encoded

            [
                'to',
                Offer::class,
                [
                    'http://joe.example.org',
                    [
                        'type' => 'Person',
                        'name' => 'Bob',
                        'url'  => 'http://bob.example.org',
                    ],
                ],
            ],
            # Set to with an array of mixed URL and persons
            ['to', Offer::class, []],
            # Set to with an empty array

            ['totalItems', Collection::class, 0],
            # Set totalItems as 0
            ['totalItems', Collection::class, 42],
            # Set totalItems as 42

            ['type', Person::class, 'Person'],
            # Set type as a string

            ['units', Place::class, 'miles'],
            # Set units as a basic units
            ['units', Place::class, 'http://example.org/my-units'],
            # Set units as a xsd:anyURI

            ['updated', ObjectType::class, '2016-05-10T00:00:00Z'],
            # Set updated as a Datetime (UTC)
            ['updated', ObjectType::class, '2015-01-31T06:00:00-08:00'],
            # Set updated as a Datetime (TZ)

            [
                'url',
                Note::class,
                [
                    'type' => 'Link',
                    'href' => 'http://example.org/url',
                ],
            ],
            # Set url as Link
            [
                'url',
                Note::class,
                [
                    [
                        'type' => 'Link',
                        'href' => 'http://example.org/url',
                    ],
                    'http://example.org/4q-sales-forecast.pdf',
                ],
            ],
            # Set url as an array of Link and URL
            ['url', Document::class, 'http://example.org/4q-sales-forecast.pdf'],
            # Set url as a URL

            ['width', Link::class, 42],
            # Set width

            ['id', ObjectType::class, 'http://sally.example.org'],
            # Set an id
        ];
    }

    public static function providerDoubleHttp()
    {
        return  # Set icon as a string URL
            [
                [
                    'icon',
                    Note::class,
                    [
                        'href' => 'http://example.org/icon',
                        'href' => 'http://example.org/icon2',
                    ],
                ],
            ];
    }

    /**
     * Check that all core objects have a correct type property.
     * It checks that getter is working well too.
     *
     * @throws Exception
     */
    #[DataProvider('providerDoubleHttp')]
    #[DataProvider('getValidAttributesScenarios')]
    public function testValidAttributesScenarios($attr, $type, $value): void
    {
        $object          = new $type();
        $object->{$attr} = $value;

        // Cast $value
        if (is_array($value)) {
            if (isset($value['type'])) {
                $value = Type::create($value);
            } elseif (is_int(key($value))) {
                $value = array_map(
                    function ($value) {
                        return is_array($value) && isset($value['type'])
                            ? Type::create($value)
                            : $value;
                    },
                    $value,
                );
            }
        }

        self::assertEquals($value, $object->{$attr});
    }

    /**
     * Validator add method MUST receive an object that implements \ActivityPhp\Type\ValidatorInterface interface
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function testValidatorAddNotValidCustomValidator(): void
    {
        $this->expectException(Exception::class);

        Validator::add(
            'custom',
            new class () {
                public function validate($value): bool
                {
                    return true;
                }
            },
        );
    }
}
