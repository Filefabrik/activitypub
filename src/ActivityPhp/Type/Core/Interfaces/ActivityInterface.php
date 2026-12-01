<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Core\Interfaces;

/**
 * \ActivityPhp\Type\Core\AbstractActivity implements only common
 * attributes between Activity and IntransitiveActivity.
 *
 * It SHOULD NOT be used as if.
 *
 * Please use IntransitiveActivity or Activity instead.
 *
 * @see https://www.w3.org/TR/activitystreams-core/#activities
 * @see https://www.w3.org/TR/activitystreams-core/#intransitiveactivities
 */
interface ActivityInterface extends AbstractObjectInterface
{

}
