<?php

declare(strict_types=1);

/*
 * This file is part of the ActivityPhp package.
 *
 * Copyright (c) landrok at github.com/landrok
 *
 * For the full copyright and license information, please see
 * <https://github.com/landrok/activitypub/blob/master/LICENSE>.
 */

namespace ActivityPhp\Type\Extended\Activity;

use ActivityPhp\Type\Core\AbstractActivityAbstract;
use ActivityPhp\Type\Definitions\ActivityExtend;
use ActivityPhp\Type\Definitions\Support\Util;

/**
 * \ActivityPhp\Type\Extended\Activity\TentativeAccept is an
 * implementation of one of the Activity Streams Extended Types.
 *
 * A specialization of Accept indicating that the acceptance is
 * tentative.
 *
 * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-tentativeaccept
 */
class TentativeAccept extends AbstractActivityAbstract
{
    /**
     * @var string
     */
    protected string $type = 'TentativeAccept';

    public function getDefinitions(): array
    {
        return Util::mergeDefinitions(parent::class,ActivityExtend::class);
    }
}
