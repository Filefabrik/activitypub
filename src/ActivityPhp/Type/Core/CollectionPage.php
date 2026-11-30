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

use ActivityPhp\Type\Core\Interfaces\CollectionPageInterface;
use ActivityPhp\Type\Core\Support\CollectionPageTrait;

/**
 * CollectionPage is an implementation of one
 * of the Activity Streams Core Types.
 *
 * Used to represent distinct subsets of items from a Collection.
 *
 * @see https://www.w3.org/TR/activitystreams-core/#paging
 */
final class CollectionPage extends AbstractObjectType implements CollectionPageInterface
{
    use CollectionPageTrait;

    /**
     * @var string
     */
    protected string $type = 'CollectionPage';

}
