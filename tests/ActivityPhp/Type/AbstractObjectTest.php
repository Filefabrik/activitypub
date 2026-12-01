<?php

namespace ActivityPhpTest\Type;

use ActivityPhp\Exceptions\ValueExceptionActivityPub;
use ActivityPhp\Type;
use ActivityPhp\Type\AbstractObject;
use ActivityPhpTest\Helpers\InternalTestCase;
use ActivityPhpTest\TestClasses\MyCustomType;
use ActivityPhpTest\TestClasses\MyIndependentType;
use Exception;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(AbstractObject::class)]
final class AbstractObjectTest extends InternalTestCase
{
    /**
     * Test valid setters
     *
     * @throws Exception
     * @throws Exception
     */
    public function testValidSetters(): void
    {
        $type = Type::create('ObjectType');

        $value    = 'http://example1.com';
        $type->id = $value;
        self::assertEquals($value, $type->id);

        $value = 'http://example2.com';
        $type->set('id', $value);
        self::assertEquals($value, $type->id);

        $value = 'http://example3.com';
        $type->setId($value);
        self::assertEquals($value, $type->id);
    }

    /**
     * Test valid getters
     *
     * @throws Exception
     * @throws Exception
     * @throws Exception
     */
    public function testValidGetters(): void
    {
        $type = Type::create('ObjectType');

        $value    = 'http://example1.com';
        $type->id = $value;
        self::assertEquals($value, $type->id);

        $value = 'http://example2.com';
        $type->set('id', $value);
        self::assertEquals($value, $type->getId());

        $value = 'http://example3.com';
        $type->setId($value);
        self::assertEquals($value, $type->get('id'));
    }

    /**
     * Getting a non defined should throw an exception
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function testGetEmptyProperty(): void
    {
        $this->expectException(ValueExceptionActivityPub::class);

        $object = Type::create('ObjectType');
        $object->myCustomAttribute;
    }

    /**
     * Setting without argument should throw an exception
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function testSetWithNoArgument(): void
    {
        $this->expectException(ValueExceptionActivityPub::class);

        $object = Type::create('ObjectType');
        $object->setMyCustomAttribute();
    }

    /**
     * Call an undefined method
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function testCallUndefinedMethod(): void
    {
        $this->expectException(Exception::class);

        $object = Type::create('ObjectType');
        $object->illegalCall();
    }

    /**
     * tests getProperties() method
     *
     * @throws Exception
     */
    public function testGetProperties(): void
    {
        $expected = [
            'type',
            'id',
            'name',
            'nameMap',
            'href',
            'hreflang',
            'mediaType',
            'rel',
            'height',
            'preview',
            'width',
        ];

        self::assertEquals(
            $expected,
            Type::create('Link')
                ->getProperties(),
        );
    }

    /**
     * tests toArray() method
     *
     * @throws Exception
     */
    public function testToArrayWithEmptyProperties(): void
    {
        $expected = [
            'type' => 'Link',
            'name' => 'An example',
            'href' => 'http://example.com',
        ];

        self::assertEquals(
            $expected,
            Type::create('Link', $expected)
                ->toArray(),
        );
    }

    /**
     * Try to set a property without any validator
     *
     * @throws Exception
     */
    public function testToSetFreeProperty(): void
    {
        Type::add('MyCustomType', MyCustomType::class);

        $expected   = [
            'type'               => 'MyCustomType',
            'customFreeProperty' => 'Free value',
            'streams'            => [],
        ];
        $customType = Type::create('MyCustomType', $expected);

        self::assertEquals(
            $expected,
            $customType->toArray(),
        );

        self::assertSame($customType->getType(), 'MyCustomType');
    }

    /**
     * Try to set a property without any validator
     *
     * @throws Exception
     */
    public function testToSetFreeIndependent(): void
    {
        Type::add('MyIndependentType', MyIndependentType::class);

        $expected = [
            'type'               => 'MyCustomType',
            'customFreeProperty' => 'Free value',
        ];

        self::assertEquals(
            $expected,
            Type::create('MyIndependentType', $expected)
                ->toArray(),
        );
    }

    /**
     * tests toArray() method
     *
     * @throws Exception
     */
    public function testToArrayWithSomePropertiesSet(): void
    {
        $expected = [
            'type' => 'Link',
        ];

        self::assertEquals(
            $expected,
            Type::create('Link')
                ->toArray(),
        );
    }

    /**
     * tests toJson() method
     *
     * @throws Exception
     */
    public function testToJson(): void
    {
        self::assertEquals(
            '{"type":"Link"}',
            Type::create('Link')
                ->toJson(),
        );
    }

    /**
     * tests toJson() method
     *
     * @throws Exception
     */
    public function testToJsonWithSomeProperties(): void
    {
        $expected = [
            'type' => 'Link',
            'name' => 'An example',
            'href' => 'http://example.com',
        ];

        self::assertEquals(
            '{"type":"Link","name":"An example","href":"http:\/\/example.com"}',
            Type::create($expected)
                ->toJson(),
        );
    }

    /**
     * tests toJson() method and PHP JSON options
     *
     * @throws Exception
     */
    public function testToJsonWithPhpOptions(): void
    {
        $expected = [
            'type' => 'Link',
            'name' => 'An example',
            'href' => 'http://example.com',
        ];

        self::assertEquals(
            '{'."\n".
            '    "type": "Link",'."\n".
            '    "name": "An example",'."\n".
            '    "href": "http:\/\/example.com"'."\n".
            '}',
            Type::create($expected)
                ->toJson(JSON_PRETTY_PRINT),
        );
    }

    /**
     * Tests has() method throws an Exception with $strict=true
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function testHasStrictCheck(): void
    {
        $this->expectException(Exception::class);

        $object = Type::create('ObjectType');
        $object->has('UndefinedProperty', true);
    }

    /**
     * Tests has() method returns false with $strict=false
     *
     * @throws Exception
     * @throws Exception
     */
    public function testHasCheck(): void
    {
        $object = Type::create('ObjectType');

        self::assertFalse(
            $object->has('UndefinedProperty'),
        );
    }
}
