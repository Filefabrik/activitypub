<?php

namespace ActivityPhpTest\Type;

use ActivityPhp\Type;
use ActivityPhp\Type\TypeConfiguration as Config;
use ActivityPhpTest\Helpers\InternalTestCase;
use Exception;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Type\TypeConfiguration::class)]
final class TypeConfigurationTest extends InternalTestCase
{
    /**
     * Giving a value for an undefined property - 'ignore' mode
     * This should return null as property is ignored
     *
     * @throws Exception
     * @throws Exception
     */
    public function testIgnoreModeDoesNotThrowException(): void
    {
        $type = Type::create('Note');

        Config::set('undefined_properties', 'ignore');

        self::assertEquals(
            null,
            $type->undefined_property
        );

        $type->undefined_property = 'OK';

        self::assertEquals(
            null,
            $type->undefined_property
        );
    }

    /**
     * Giving a value for an undefined property - 'include' mode
     * This should returns the value when defined.
     *
     * @throws Exception
     * @throws Exception
     */
    public function testIncludeModeDoesNotThrowException(): void
    {
        $type = Type::create('Note');

        Config::set('undefined_properties', 'include');

        self::assertEquals(
            null,
            $type->undefined_property
        );

        $type->undefined_property = 'OK';

        self::assertEquals(
            'OK',
            $type->undefined_property
        );
    }

    /**
     * Include mode create new types on the fly
     *
     * @throws Exception
     * @throws Exception
     * @throws Exception
     */
    public function testIncludeModeDoesCreateNewTypes(): void
    {
        Config::set('undefined_properties', 'include');

        $type = Type::create('CustomIncludeType');

        self::assertEquals(
            'CustomIncludeType',
            $type->type
        );

        Config::set('undefined_properties', 'strict');
    }
}
