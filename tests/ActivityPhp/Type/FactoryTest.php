<?php

namespace ActivityPhpTest\Type;

use ActivityPhp\Type;
use ActivityPhpTest\Helpers\InternalTestCase;
use ActivityPhpTest\TestClasses\MyCustomType;
use ActivityPhpTest\TestClasses\MyCustomValidator;
use Exception;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

#[CoversClass(Type::class)]
class FactoryTest extends InternalTestCase
{
    /**
     * Valid scenarios provider
     */
    public static function getShortTypes(): array
    {
        # Short type name
        return [
            ['Activity'],
            ['Collection'],
            ['CollectionPage'],
            ['IntransitiveActivity'],
            ['Link'],
            ['ObjectType'],
            ['Object'],
            ['OrderedCollection'],
            ['OrderedCollectionPage'],
            ['Application'],
            ['Group'],
            ['Organization'],
            ['Person'],
            ['Service'],
            ['Accept'],
            ['Add'],
            ['Announce'],
            ['Arrive'],
            ['Block'],
            ['Create'],
            ['Delete'],
            ['Dislike'],
            ['Flag'],
            ['Follow'],
            ['Ignore'],
            ['Invite'],
            ['Join'],
            ['Leave'],
            ['Like'],
            ['Listen'],
            ['Move'],
            ['Offer'],
            ['Question'],
            ['Read'],
            ['Reject'],
            ['Remove'],
            ['TentativeAccept'],
            ['TentativeReject'],
            ['Travel'],
            ['Undo'],
            ['Update'],
            ['View'],
            ['Article'],
            ['Audio'],
            ['Document'],
            ['Event'],
            ['Image'],
            ['Mention'],
            ['Note'],
            ['Page'],
            ['Place'],
            ['Profile'],
            ['Relationship'],
            ['Tombstone'],
            ['Video'],
        ];
	}

    /**
     * Check that all core objects have a correct type property.
     *
     * @throws \Exception
     */
    #[DataProvider('getShortTypes')]
    public function testShortTypesInstanciation($type): void
    {
        $class = Type::create($type, ['name' => strtolower($type)]);

        // Assert affectation
        self::assertEquals(
            strtolower($type),
            $class->name
        );

        // Object has two names: Object and ObjectType
        if ('ObjectType' === $type) {
            $type = 'Object';
        }

        // Assert type property
        self::assertEquals(
            $type,
            $class->type
        );
    }

    /**
     * Scenario for an undefined type
     */
    public function testUndefinedType(): void
    {
        $this->expectException(Exception::class);

        $class = Type::create('UndefinedType');
    }

    /**
     * Scenario for a custom validator
     *
     * - Add a validator in the pool for 'customProperty' attribute
     * - Create a type with this property and affect a correct value
     *
     * @throws \Exception
     * @throws \Exception
     * @throws \Exception
     */
    public function testCustomValidatorSuccess(): void
    {
        Type::add('MyCustomType', MyCustomType::class);
        Type::addValidator('customProperty', MyCustomValidator::class);
        $type = Type::create(
            'MyCustomType',
            ['customProperty' => 'My value']
        );

        // Assert type property
        self::assertEquals(
            'My value',
            $type->customProperty
        );
    }

    /**
     * Scenario for instanciating a Type with a single array parameter
     *
     * @throws \Exception
     */
    public function testShortCallSuccess(): void
    {
        $type = Type::create([
            'type' => 'Note',
            'id' => 'http://example.org/missing-type'
        ]);

        // Assert type property
        self::assertEquals(
            'Note',
            $type->type
        );

        // Assert another property
        self::assertEquals(
            'http://example.org/missing-type',
            $type->id
        );
    }

    /**
     * Scenario for instanciating a Type with a single array parameter
     * for a failing value (missing type property)
     */
    public function testShortCallFailing(): void
    {
        $this->expectException(Exception::class);

        $type = Type::create(
            ['id' => 'http://example.org/missing-type']
        );
    }

    /**
     * Scenario for instanciating a Type with a single parameter that
     * is not an array.
     */
    public function testShortCallFailingIntGiven(): void
    {
        $this->expectException(Exception::class);

        $type = Type::create(
            42
        );
    }

    /**
     * Scenario for a custom classes and custom validator with an
     * failing value
     */
    public function testCustomValidatorFailing(): void
    {
        $this->expectException(Exception::class);

        Type::addValidator('customProperty', MyCustomValidator::class);
        $type = Type::create(
            'MyCustomType',
            ['customProperty' => 'Bad value']
        );
    }

    /**
     * Scenario for a custom type
     *
     * - Add a Type in the pool with 'Person' name
     * - Instanciate and sets customType value
     *
     * @throws \Exception
     * @throws \Exception
     */
    public function testCustomTypeSuccess(): void
    {
        Type::add('Person', MyCustomType::class);
        $type = Type::create(
            'Person',
            ['customProperty' => 'My value']
        );

        // Assert type property
        self::assertEquals(
            'My value',
            $type->customProperty
        );
    }

    /**
     * Scenario for a custom classes with a failing value
     */
    public function testCustomTypeFailing(): void
    {
        $this->expectException(Exception::class);

        Type::add('Person', 'MyUndefinedType');
    }

    /**
     * Test a copy of an AS object
     *
     * @throws \Exception
     * @throws \Exception
     */
    public function testCopy(): void
    {
        $original = Type::create([
            'type' => 'Note',
            'id' => 'http://example.org/original-id'
        ]);

        $copy = $original->copy();

        // Assert type are equals
        self::assertEquals(
            $original->type,
            $copy->type
        );

        // Assert all properties are equals
        self::assertEquals(
            $original->toArray(),
            $copy->toArray()
        );

        // Change a value
        $copy->id = 'http://example.org/copy-id';

        // Change is ok for the copy
        self::assertEquals(
            'http://example.org/copy-id',
            $copy->id
        );

        // Assert original is not affected
        self::assertEquals(
            'http://example.org/original-id',
            $original->id
        );
    }

    /**
     * Test copy chaining
     *
     * @throws \Exception
     * @throws \Exception
     */
    public function testCopyChaining(): void
    {
        $original = Type::create([
            'type' => 'Note',
            'id' => 'http://example.org/original-id'
        ]);

        $copy = $original->copy()->setId(
            'http://example.org/copy-id'
        );

        // Change is ok for the copy
        self::assertEquals(
            'http://example.org/copy-id',
            $copy->id
        );

        // Assert original is not affected
        self::assertEquals(
            'http://example.org/original-id',
            $original->id
        );
    }

    /**
     * Test creating a type from a JSON string
     *
     * @throws \Exception
     */
    public function testFromJson(): void
    {
        $json = '{"type":"Note","content":"A content for my note"}';

        $note = Type::fromJson($json);

        self::assertEquals(
            $json,
            $note->toJson()
        );
    }

    /**
     * Test creating a type from a malformed JSON string
     */
    public function testFromJsonMalformedJsonString(): void
    {
        $this->expectException(Exception::class);

        $json = '{';
        $note = Type::fromJson($json);
    }

    /**
     * Test creating a type from a JSON string which does not contains
     * an array.
     */
    public function testFromJsonNotAnArray(): void
    {
        $this->expectException(Exception::class);

        $json = '"OK"';
        $note = Type::fromJson($json);
    }
}
