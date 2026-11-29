<?php

declare(strict_types=1);

namespace ActivityPhpTest\Type\Core;

use ActivityPhp\Type\Core\Activity;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(\ActivityPhp\Type\Core\Activity::class)]
class ActivityTest extends TestCase
{

    public function testActivity(): void
    {
        $activity = new Activity();
        $defs     = $activity->getDefinitions();
    }
}
