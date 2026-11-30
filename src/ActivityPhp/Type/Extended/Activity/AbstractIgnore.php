<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Extended\Activity;

use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Core\Interfaces\ActivityExtendInterface;
use ActivityPhp\Type\Core\Interfaces\ActivityInterface;
use ActivityPhp\Type\Core\Support\ActivityTrait;
use ActivityPhp\Type\Extended\Activity\Support\ActivityExtendTrait;

abstract class AbstractIgnore extends AbstractObjectType implements ActivityInterface, ActivityExtendInterface
{
    use ActivityTrait;
    use ActivityExtendTrait;

    /**
     * @var string
     */
    protected string $type = 'Ignore';
}
