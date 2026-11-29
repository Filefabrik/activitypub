<?php

declare(strict_types=1);

namespace ActivityPhpTest\Type\Definitions;

use ActivityPhp\Type\Definitions\ObjectType;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertCount;

#[CoversClass(\ActivityPhp\Type\Definitions\ObjectType::class)]
class ObjectTypeTest extends TestCase
{
    public function testCount(): void
    {
        $abs = new class extends ObjectType {
        };
        assertCount(
            32,
            $abs::getDefinitions(),
        );
    }
}
