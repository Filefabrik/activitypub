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

use ActivityPhp\Type\AbstractObject;
use ActivityPhp\Type\Core\Interfaces\LinkInterface;
use ActivityPhp\Type\Core\Support\LinkTrait;

/**
 * \ActivityPhp\Type\Core\Link is an implementation of one of the
 * Activity Streams Core Types.
 *
 * A Link describes a qualified, indirect reference to another resource.
 * The properties of the Link object are not the properties of the
 * referenced resource, but are provided as hints for rendering agents
 * to understand how to make use of the resource.
 *
 * @see https://www.w3.org/TR/activitystreams-core/#link
 */
final class Link extends AbstractObject implements LinkInterface
{
    use LinkTrait;

    /**
     * @var string
     */
    protected string $type = 'Link';
}
