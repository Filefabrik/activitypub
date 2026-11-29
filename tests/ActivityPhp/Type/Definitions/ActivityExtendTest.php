<?php

declare(strict_types=1);

namespace ActivityPhpTest\Type\Definitions;

use ActivityPhp\Type\Definitions\ActivityExtend;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertCount;

#[CoversClass(ActivityExtend::class)]
class ActivityExtendTest extends TestCase
{
    public function testCount(): void
    {
        $abs = new class extends ActivityExtend {
        };
        assertCount(
            1,
            $abs::getDefinitions(),
        );
    }
}
