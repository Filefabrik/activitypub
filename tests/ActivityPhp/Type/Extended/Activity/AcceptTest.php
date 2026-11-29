<?php

declare(strict_types=1);

namespace ActivityPhpTest\Type\Extended\Activity;

use ActivityPhp\Type\Extended\Activity\Accept;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Accept::class)]
class AcceptTest extends TestCase
{

    public function testGetDefinitions(): void
    {
        self::assertCount(12,new Accept()->getDefinitions());
    }
}
