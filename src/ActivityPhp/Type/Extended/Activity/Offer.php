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
use ActivityPhp\Type\Core\Interfaces\ActivityOfferInterface;
use ActivityPhp\Type\Core\Support\ActivityOfferTrait;

/**
 * \ActivityPhp\Type\Extended\Activity\Offer is an implementation of
 * one of the Activity Streams Extended Types.
 *
 * Indicates that the actor is offering the object. If specified, the
 * target indicates the entity to which the object is being offered.
 *
 * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-offer
 */
final class Offer extends AbstractObjectType implements ActivityOfferInterface
{
    use ActivityOfferTrait;

    /**
     * @var string
     */
    protected string $type = 'Offer';
}
