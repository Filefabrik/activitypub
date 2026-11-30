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
use ActivityPhp\Type\Core\Interfaces\ActivityIgnoreInterface;
use ActivityPhp\Type\Core\Support\ActivityIgnoreTrait;

/**
 * \ActivityPhp\Type\Extended\Activity\Ignore is an implementation of
 * one of the Activity Streams Extended Types.
 *
 * Indicates that the actor is ignoring the object.
 * The target and origin typically have no defined meaning.
 *
 * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-ignore
 */
final class Ignore extends AbstractObjectType implements ActivityIgnoreInterface
{
    use ActivityIgnoreTrait;

    /**
     * @var string
     */
    protected string $type = 'Ignore';
}
