<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Extended\Actor;

use ActivityPhp\Type\Extended\AbstractActor;

abstract class AbstractPerson extends AbstractActor
{
    /**
     * @var string
     */
    protected string $type = 'Person';
}
