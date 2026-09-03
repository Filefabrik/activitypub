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
use ActivityPhp\Type\Extended\Object\Contracts\DocumentInterface;

/**
 * \ActivityPhp\Type\Extended\Object\Page is an implementation of
 * one of the Activity Streams Extended Types.
 *
 * Represents a Web Page.
 *
 * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-page
 */
final class Page extends AbstractObjectType implements DocumentInterface
{
    /**
     * @var string
     */
    protected string $type = 'Page';
}
