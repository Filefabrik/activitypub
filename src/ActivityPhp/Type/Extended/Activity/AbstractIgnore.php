<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Extended\Activity;

use ActivityPhp\Type\Core\AbstractActivity;
use ActivityPhp\Type\Core\Interfaces\ActivityExtendInterface;
use ActivityPhp\Type\Extended\Activity\Support\ActivityExtendTrait;

abstract class AbstractIgnore extends AbstractActivity implements ActivityExtendInterface
{
    use ActivityExtendTrait;
    /**
     * @var string
     */
    protected string $type = 'Ignore';
}
