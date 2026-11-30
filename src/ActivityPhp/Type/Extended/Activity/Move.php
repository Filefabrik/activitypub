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
use ActivityPhp\Type\Core\Interfaces\ActivityInterface;
use ActivityPhp\Type\Extended\Activity\Support\ActivityExtendTrait;
use ActivityPhp\Type\Extended\Activity\Support\ActivityTrait;

/**
 * \ActivityPhp\Type\Extended\Activity\Move is an implementation of
 * one of the Activity Streams Extended Types.
 *
 * Indicates that the actor has moved object from origin to target.
 * If the origin or target are not specified, either can be determined
 * by context.
 *
 * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-move
 */
final class Move extends AbstractObjectType implements ActivityInterface, ActivityExtendInterface
{
    use ActivityTrait;
    use ActivityExtendTrait;
    /**
     * @var string
     */
    protected string $type = 'Move';
}
