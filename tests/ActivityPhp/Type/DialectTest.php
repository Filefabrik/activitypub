<?php

namespace ActivityPhpTest\Type;

use ActivityPhp\Type;
use ActivityPhp\Type\Dialect;
use ActivityPhpTest\Helpers\InternalTestCase;
use Exception;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Dialect::class)]
class DialectTest extends InternalTestCase
{
    /**
     * Test basic getters
     *
     * @throws \Exception
     * @throws \Exception
     */
    public function testBasicGetters(): void
    {
        Dialect::clear();

        // test with empty stacks
        self::assertEquals([], Dialect::getLoadedDialects());
        self::assertEquals([], Dialect::getDialects());
        self::assertEquals([], Dialect::getDefinitions());

        $dialect = [
            // Add fields to one type
            'Person' => [
                'myDialectField'
            ],
        ];

        // Simply add this dialect
        Dialect::add('mydialect', $dialect, false);

        // test with a little stack stacks
        self::assertEquals([], Dialect::getLoadedDialects());
        self::assertEquals(['mydialect'], Dialect::getDialects());
        self::assertEquals([
            'Person' => [
                'myDialectField' => [
                    'defaultValue' => '',
                    'validator'    => '',
                    'dialects'     => [
                        'mydialect',
                    ]
                ]
            ]
        ], Dialect::getDefinitions());

        // Load this dialect
        Dialect::load('mydialect');

        self::assertEquals(['mydialect'], Dialect::getLoadedDialects());
        self::assertEquals(['mydialect'], Dialect::getDialects());
    }

    /**
     * Extend one type with one property
     *
     * @throws \Exception
     * @throws \Exception
     */
    public function testExtendOneTypeWithOneProperty(): void
    {
        Dialect::clear();

        $dialect = [
            // Add fields to one type
            'Person' => [
                'myDialectField'
            ],
        ];

        // Add and load this dialect
        Dialect::add('mydialect', $dialect);

        // Set this dialect property for one type
        $type = Type::create('Person', ['myDialectField' => 1]);

        self::assertEquals(
            1,
            $type->myDialectField
        );
	}

    /**
     * Define and load a property for 2 dialect
     *
     * @throws \Exception
     * @throws \Exception
     * @throws \Exception
     */
    public function testExtendWithTwoDialects(): void
    {
        Dialect::clear();

        $dialect = [
            // Add fields to one type
            'Person' => [
                'myDialectField'
            ],
        ];

        // Add and load these dialect
        Dialect::add('myDialect', $dialect);
        Dialect::add('mySecondDialect', $dialect);

        // Set this dialect property for one type
        $type = Type::create('Person', ['myDialectField' => 1]);

        self::assertEquals(
            1,
            $type->myDialectField
        );
	}

    /**
     * Extend 2 types type with one property
     *
     * @throws \Exception
     * @throws \Exception
     * @throws \Exception
     */
    public function testExtendTwoTypeWithOneProperty(): void
    {
        Dialect::clear();

        $dialect = [
            // Add fields to one type
            'Person|Application' => [
                'myDialectField'
            ],
        ];

        // Add and load this dialect
        Dialect::add('mydialect', $dialect);

        // Set this dialect property for one type
        $person = Type::create('Person', ['myDialectField' => 1]);
        $application = Type::create('Application', ['myDialectField' => 2]);

        self::assertEquals(
            1,
            $person->myDialectField
        );
        self::assertEquals(
            2,
            $application->myDialectField
        );
	}

    /**
     * Add and load a dialect in 2 steps
     *
     * @throws \Exception
     * @throws \Exception
     * @throws \Exception
     */
    public function testAddThenLoadDialect(): void
    {
        Dialect::clear();

        $dialect = [
            // Add fields to one type
            'Person|Application' => [
                'myDialectField'
            ],
        ];

        // Simply add this dialect
        Dialect::add('mydialect', $dialect, false);

        // Load it
        Dialect::load('mydialect');

        // Set this dialect property for one type
        $person = Type::create('Person', ['myDialectField' => 1]);

        self::assertEquals(
            1,
            $person->myDialectField
        );
	}

    /**
     * Add and load all dialects in 2 steps
     *
     * @throws \Exception
     * @throws \Exception
     * @throws \Exception
     */
    public function testAddThenLoadAllDialect(): void
    {
        Dialect::clear();

        $dialect = [
            // Add fields to one type
            'Person|Application' => [
                'myDialectField'
            ],
        ];

        // Simply add this dialect
        Dialect::add('mydialect', $dialect, false);

        // Load it
        Dialect::load('*');

        // Set this dialect property for one type
        $person = Type::create('Person', ['myDialectField' => 1]);

        self::assertEquals(
            1,
            $person->myDialectField
        );
	}

    /**
     * Should throw an Exception when using a dialect that has
     * been defined and loaded, then unloaded
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function testAddLoadUnloadDialect(): void
    {
        $this->expectException(Exception::class);

        Dialect::clear();

        $dialect = [
            // Add fields to one type
            'Person|Application' => [
                'myDialectField'
            ],
        ];

        // Add and load this dialect
        Dialect::add('mydialect', $dialect);
        Dialect::unload('mydialect');

        // Set this dialect property for one type
        $person = Type::create('Person', ['myDialectField' => 1]);
	}

    /**
     * Should throw an Exception when using a dialect that has
     * been defined and loaded, then unloaded with *
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function testAddLoadUnloadAllDialects(): void
    {
        $this->expectException(Exception::class);

        Dialect::clear();

        $dialect = [
            // Add fields to one type
            'Person|Application' => [
                'myDialectField'
            ],
        ];

        // Add and load this dialect
        Dialect::add('mydialect', $dialect);
        Dialect::unload('*');

        // Set this dialect property for one type
        $person = Type::create('Person', ['myDialectField' => 1]);
	}

    /**
     * Should throw an Exception when a property has a wrong definition
     */
    public function testWrongPropertyDefinition(): void
    {
        $this->expectException(Exception::class);

        Dialect::clear();

        $dialect = [
            // Add a wrong definition (properties must be an array
            'Person|Application' =>
                'myDialectField'
            ,
        ];

        // Add and load this dialect
        Dialect::add('mydialect', $dialect);
	}

    /**
     * Should throw an Exception when using a define dialect that has
     * not been loaded
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function testUsingNotLoadedDialect(): void
    {
        $this->expectException(Exception::class);

        Dialect::clear();

        $dialect = [
            // Add fields to one type
            'Person|Application' => [
                'myDialectField'
            ],
        ];

        // Simply add this dialect
        Dialect::add('mydialect', $dialect, false);

        // Set this dialect property for one type
        $person = Type::create('Person', ['myDialectField' => 1]);
	}

    /**
     * Should throw an Exception when trying to load an undefined
     * dialect
     */
    public function testLoadingUndefinedDialect(): void
    {
        $this->expectException(Exception::class);

        Dialect::clear();

        Dialect::load('mydialect');
	}

    /**
     * Throw an Exception when trying to use a type that has been
     * unloaded
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function testUsingAnUnloadedType(): void
    {
        $this->expectException(Exception::class);

        Dialect::clear();

        $dialect = [
            // A new type
            'MyDialectType' => [
                'myDialectField'
            ],
        ];

        // Add and load
        Dialect::add('mydialect', $dialect);
        Dialect::unload('mydialect');
        Type::create('MyDialectType');
	}

    /**
     * Create a new callable type with dialect
     *
     * @throws \Exception
     * @throws \Exception
     */
    public function testCreateANewDialectType(): void
    {
        Dialect::clear();

        $dialect = [
            // A new type
            'MyDialectType' => [
                'myDialectField'
            ],
        ];

        // Add and load
        Dialect::add('mydialect', $dialect);
        $type = Type::create('MyDialectType', ['myDialectField' => 1]);

        self::assertEquals(
            1,
            $type->myDialectField
        );
	}
}
