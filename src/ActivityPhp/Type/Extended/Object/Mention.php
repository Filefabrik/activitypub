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

use ActivityPhp\Type\AbstractObject;
use ActivityPhp\Type\Core\Interfaces\LinkInterface;
use ActivityPhp\Type\Core\Support\LinkTrait;

/**
 * \ActivityPhp\Type\Extended\Object\Mention is an implementation of
 * one of the Activity Streams Extended Types.
 *
 * A specialized Link that represents an @mention.
 *
 * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-mention
 */
final class Mention extends AbstractObject implements LinkInterface
{
    use LinkTrait;

    /**
     * @var string
     */
    protected string $type = 'Mention';

    // summary is not part of the link, is mention special
    protected $summary;

}
