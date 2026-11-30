<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Core;

use ActivityPhp\Type\Core\Interfaces\ActivityExtendInterface;
use ActivityPhp\Type\Extended\Activity\Support\ActivityExtendTrait;

final class Activity extends AbstractActivity implements ActivityExtendInterface
{
    use ActivityExtendTrait;

    /**
     * @var string
     */
    protected string $type = 'Activity';

}
