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

use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Core\Interfaces\ActivityExtendInterface;
use ActivityPhp\Type\Core\Support\ActivityExtendTrait;

/**
 * \ActivityPhp\Type\Extended\Activity\TentativeReject is an
 * implementation of one of the Activity Streams Extended Types.
 *
 * A specialization of Reject in which the rejection is considered
 * tentative.
 *
 * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-tentativereject
 */
final class TentativeReject extends AbstractObjectType implements ActivityExtendInterface
{
    use ActivityExtendTrait;

    /**
     * @var string
     */
    protected string $type = 'TentativeReject';
}
