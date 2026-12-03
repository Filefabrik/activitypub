<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\Core\Interfaces\CollectionInterface;
use ActivityPhp\Type\Core\Interfaces\LinkInterface;
use ActivityPhp\Type\Core\Interfaces\OrderedCollectionInterface;
use ActivityPhp\Type\Core\Link;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator\Support\AbstractValidator;

trait ItemsTrait
{
    use ObjectCollectionTrait;
    use CollectionItemsTrait;

    public static array $expectedClasses = [CollectionInterface::class, OrderedCollectionInterface::class];

    /**
     * Validate items value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private function _validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // Validate that container is a Collection
        AbstractValidator::isSubclass(self::class, $container);

        // URL type
        if (is_string($value)) {
            return Util::validateUrl($value);
        }

        if (is_array($value)) {
            // Empty array
            if (0 === count($value)) {
                return true;
            }
            $value = Util::arrayToType($value);
        }

        // Link type
        if (is_object($value)) {
            return Util::subclassOfStrict($value, LinkInterface::class);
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
