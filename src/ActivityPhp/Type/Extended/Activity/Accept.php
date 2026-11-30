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
 * \ActivityPhp\Type\Extended\Activity\Accept is an implementation of
 * one of the Activity Streams Extended Types.
 *
 * Indicates that the actor accepts the object. The target property can
 * be used in certain circumstances to indicate the context into which
 * the object has been accepted.
 *
 * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-accept
 */
final class Accept extends AbstractObjectType implements ActivityInterface, ActivityExtendInterface
{
    use ActivityTrait;
    use ActivityExtendTrait;

    /**
     * @var string
     */
    protected string $type = 'Accept';
}
