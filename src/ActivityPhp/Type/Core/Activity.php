<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Core;

use ActivityPhp\Type\Core\Interfaces\ActivityExtendInterface;
use ActivityPhp\Type\Core\Support\ActivityTrait;
use ActivityPhp\Type\Extended\Activity\Support\ActivityExtendTrait;

final class Activity extends AbstractObjectType implements ActivityExtendInterface
{
    use ActivityExtendTrait;
    use ActivityTrait;

    /**
     * @var string
     */
    protected string $type = 'Activity';

}
