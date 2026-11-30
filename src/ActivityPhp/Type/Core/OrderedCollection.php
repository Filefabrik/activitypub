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

namespace ActivityPhp\Type\Core;

use ActivityPhp\Type\Core\Interfaces\OrderedCollectionInterface;
use ActivityPhp\Type\Core\Support\CollectionTrait;

/**
 * \ActivityPhp\Type\Core\OrderedCollection is an implementation of one
 * of the Activity Streams Core Types.
 *
 * A subtype of Collection in which members of the logical collection
 * are assumed to always be strictly ordered.
 *
 * @see https://www.w3.org/TR/activitystreams-core/#collections
 */
final class OrderedCollection extends AbstractObjectType implements OrderedCollectionInterface
{
    use CollectionTrait;

    /**
     * @var string
     */
    protected string $type = 'OrderedCollection';
}
