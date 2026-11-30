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

namespace ActivityPhp\Type\Extended\Actor;

use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Core\Interfaces\ActorInterface;
use ActivityPhp\Type\Core\Support\ActorTrait;

/**
 * \ActivityPhp\Type\Extended\Actor\Person is an implementation of
 * one of the Activity Streams Extended Types.
 *
 * Represents an individual person.
 *
 * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-person
 */
final class Person extends AbstractObjectType implements ActorInterface
{
    use ActorTrait;

    protected string $type = 'Person';
}
