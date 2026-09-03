<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Extended\Activity;

use ActivityPhp\Type\Core\AbstractActivity;

abstract class AbstractIntransitiveActivity extends AbstractActivity
{
    /**
     * @var string
     */
    protected string $type = 'IntransitiveActivity';

}
