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

use ActivityPhp\Type\Core\Interfaces\CollectionInterface;
use ActivityPhp\Type\Core\Support\CollectionTrait;

/**
 * \ActivityPhp\Type\Core\Collection is an implementation of one of the
 * Activity Streams Core Types.
 *
 * Collection objects are a specialization of the base Object that serve
 * as a container for other Objects or Links.
 *
 * @see https://www.w3.org/TR/activitystreams-core/#collections
 */
final class Collection extends AbstractObjectType implements CollectionInterface
{
    use CollectionTrait;

    protected string $type = 'Collection';
}
