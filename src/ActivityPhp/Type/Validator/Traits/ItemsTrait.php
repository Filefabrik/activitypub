<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\APObjectInterface;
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
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private function _validate(mixed $value, APObjectInterface $container): bool
    {
        // Validate that container is a Collection
        Util::subclassOfStrict(
            $container,
            [Collection::class, OrderedCollectionInterface::class],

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
            return Util::subclassOfStrict($value, Link::class);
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
