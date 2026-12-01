<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\Collection;
use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\Core\Interfaces\CollectionInterface;
use ActivityPhp\Type\Util;

trait CurrentTrait
{
    /**
     * Validate a current attribute value
     *
     * @param string $value
     * @param mixed  $container
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private function _validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // Container must be a Collection
        Util::subclassOfStrict($container, [Collection::class, CollectionInterface::class]);

        // URL
        if (Util::validateUrl($value)) {
            return true;
        }

        // Link or CollectionPage
        return Util::validateLink($value) || Util::validateCollectionPage($value);
    }
}
