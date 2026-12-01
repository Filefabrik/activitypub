<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Core\Support;

use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Core\Link;

/**
 * \ActivityPhp\Type\Core\Activity is an implementation of one of the
 * Activity Streams Core Types.
 *
 * Activity objects are specializations of the base Object type that
 * provide information about actions that have either already occurred,
 * are in the process of occurring, or may occur in the future.
 *
 * @see https://www.w3.org/TR/activitystreams-core/#activities
 *
 */
/**
 * this is ActivityExtendInterface
 * @method setObject()
 * @method getObject();
 */
trait ActivityExtendTrait
{
    use ActivityTrait;

    /**
     * Describes the direct object of the activity.
     * For instance, in the activity "John added a movie to his
     * wishlist", the object of the activity is the movie added.
     *
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-object-term
     *
     * @var string |AbstractObjectType|Link |null
     */
    protected Link|string|null|AbstractObjectType $object = null;
}
