<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Core;

use ActivityPhp\Type\Core\Interfaces\ActivityExtendInterface;
use ActivityPhp\Type\Extended\Activity\Support\ActivityExtendTrait;
use ActivityPhp\Type\Extended\Activity\Support\ActivityTrait;

final class Activity extends AbstractObjectType implements ActivityExtendInterface
{
    use ActivityExtendTrait;
    use ActivityTrait;

    /**
     * @var string
     */
    protected string $type = 'Activity';

}
