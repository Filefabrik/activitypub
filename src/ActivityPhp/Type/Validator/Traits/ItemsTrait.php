<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\Collection;
use ActivityPhp\Type\Core\Contracts\OrderedCollectionInterface;
use ActivityPhp\Type\Core\Link;
use ActivityPhp\Type\Util;

trait ItemsTrait
{
    use ObjectCollectionTrait;
    use CollectionItemsTrait;

    /**
     * Validate items value
     *
     * @param string $value
     * @param mixed  $container A Collection type
     *
     * @return bool
     * @throws \Exception
     */
    private function _validate($value, $container): bool
    {
        // Validate that container is a Collection
        Util::subclassOf(
            $container,
            [Collection::class, OrderedCollectionInterface::class],
            true,
        );

        // URL type
        if (is_string($value)) {
            return Util::validateUrl($value);
        }

        if (is_array($value)) {
            // Empty array
            if (!count($value)) {
                return true;
            }
            $value = Util::arrayToType($value);
        }

        // Link type
        if (is_object($value)) {
            return Util::subclassOf($value, Link::class, true);
        }

        // A Collection
        if (!is_array($value)) {
            return false;
        }

        if (!count($value)) {
            return false;
        }

        return $this->validateObjectCollection(
            $value,
            $this->getCollectionItemsValidator(),
        );
    }
}
