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
use ActivityPhp\Type\Core\Interfaces\ActivityInterface;
use ActivityPhp\Type\Core\Interfaces\IntransitiveActivityInterface;
use ActivityPhp\Type\Core\Support\ActivityTrait;

/**
 * \ActivityPhp\Type\Extended\Activity\Arrive is an implementation of
 * one of the Activity Streams Extended Types.
 *
 * An IntransitiveActivity that indicates that the actor has arrived at
 * the location. The origin can be used to identify the context from
 * which the actor originated.
 * The target typically has no defined meaning.
 *
 * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-arrive
 *      // AbstractIntransitiveActivity
 */
final class Arrive extends AbstractObjectType implements IntransitiveActivityInterface, ActivityInterface
{
    use ActivityTrait;

    /**
     * @var string
     */
    protected string $type = 'Arrive';
}
