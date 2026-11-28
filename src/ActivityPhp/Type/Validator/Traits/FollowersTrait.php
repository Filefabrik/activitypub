<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\Collection;
use ActivityPhp\Type\Core\OrderedCollection;
use ActivityPhp\Type\Extended\AbstractActor;
use ActivityPhp\Type\Util;

trait FollowersTrait
{
    /**
     * Validate a FOLLOWERS attribute value
     *
     * @param string|object $value
     * @param object        $container
     *
     * @throws \Exception
     * @todo Support indirect reference for followers attribute?
     */
    private function _validate($value, $container): bool
    {
        // Validate that container is an AbstractActor type
        Util::subclassOf($container, AbstractActor::class, true);

        if (is_string($value)) {
            return Util::validateUrl($value);
        }

        // A collection
        return is_object($value)
            ? $this->validateObject($value)
            : false;
    }

    /**
     * Validate that it is an OrderedCollection or a Collection
     *
     * @param object $collection
     *
     * @return bool
     * @throws \Exception
     */
    protected function validateObject($collection): bool
    {
        return Util::subclassOf(
                $collection,
                OrderedCollection::class,
            ) || Util::subclassOf(
                $collection,
                Collection::class,
            );
    }
}
