<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Extended\Activity;

use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Core\Interfaces\ActivityExtendInterface;
use ActivityPhp\Type\Core\Support\ActivityExtendTrait;

abstract class AbstractReject extends AbstractObjectType implements ActivityExtendInterface
{

    use ActivityExtendTrait;

    /**
     * @var string
     */
    protected string $type = 'Reject';
}
