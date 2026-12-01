<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\Collection;
use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\Core\OrderedCollection;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator\Support\AbstractValidator;

trait FollowersTrait
{

    /**
     * Validate a FOLLOWERS attribute value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @todo Support indirect reference for followers attribute?
     */
    private function _validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // Validate that container is an AbstractActor type
        AbstractValidator::isSubclass(self::class, $container);

        if (is_string($value)) {
            return Util::validateUrl($value);
        }

        // A collection
        return is_object($value) && $this->validateObject($value);
    }

    /**
     * Validate that it is an OrderedCollection or a Collection
     *
     * @param object $collection
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    protected function validateObject($collection): bool
    {
        return Util::subclassOf($collection, [Collection::class, OrderedCollection::class]);
    }
}
