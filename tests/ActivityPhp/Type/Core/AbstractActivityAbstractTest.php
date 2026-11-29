<?php

declare(strict_types=1);

namespace ActivityPhpTest\Type\Core;

use ActivityPhp\Type\Core\AbstractActivityAbstract;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(\ActivityPhp\Type\Core\AbstractActivityAbstract::class)]
class AbstractActivityAbstractTest extends TestCase
{

    public function testGetDefinitions(): void
    {
        AbstractActivityAbstract::getDefinitions();
    }
}
