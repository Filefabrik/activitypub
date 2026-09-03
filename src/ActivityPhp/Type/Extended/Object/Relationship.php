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

namespace ActivityPhp\Type\Extended\Object;

use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Core\Link;
use ActivityPhp\Type\Core\ObjectType;

/**
 * \ActivityPhp\Type\Extended\Object\Relationship is an implementation of
 * one of the Activity Streams Extended Types.
 *
 * Describes a relationship between two individuals.
 * $subject (source) has a $relationship with $object (target)
 *
 * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-relationship
 */
final class Relationship extends AbstractObjectType
{
    /**
     * @var string
     */
    protected string $type = 'Relationship';

    /**
     * One of the connected individuals.
     *
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-subject
     *
     * @var  string| ObjectType| Link| null
     */
    protected Link|string|null|ObjectType $subject = null;

    /**
     * The entity to which the subject is related.
     *
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-object-term
     *
     * @var string| ObjectType| Link| null
     */
    protected Link|string|null|ObjectType $object = null;

    /**
     * Type of relationship
     *
     * @var string|null URL
     */
    protected ?string $relationship = null;
}
