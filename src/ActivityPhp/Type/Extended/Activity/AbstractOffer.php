<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Extended\Activity;

use ActivityPhp\Type\Core\AbstractActivityAbstract;

abstract class AbstractOffer extends AbstractActivityAbstract
{
    /**
     * @var string
     */
    protected string $type = 'Offer';
}
