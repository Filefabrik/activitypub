<?php

namespace ActivityPhpTest\Type;

use ActivityPhp\Type;
use ActivityPhp\Type\TypeResolver;
use ActivityPhpTest\Helpers\InternalTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(TypeResolver::class)]
class TypeResolverTest extends InternalTestCase
{
    /**
     * Pass an object with a bad poolname
     *
     * @throws \Exception
     */
    public function testIsScopeReturnFalse(): void
    {
        $type = Type::create('Note');

        self::assertFalse(
            TypeResolver::isScope($type, 'undefined scope')
        );
	}
}
