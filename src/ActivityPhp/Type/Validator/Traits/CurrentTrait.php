<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\Collection;
use ActivityPhp\Type\Core\Contracts\CollectionInterface;
use ActivityPhp\Type\Util;
use Exception;

trait CurrentTrait
{
    /**
     * Validate a current attribute value
     *
     * @param string $value
     * @param mixed  $container
     *
     * @throws Exception
     */
    private function _validate(mixed $value, object $container): bool
    {
        // Container must be a Collection
        Util::subclassOf($container, [Collection::class, CollectionInterface::class], true);

        // URL
        if (Util::validateUrl($value)) {
            return true;
        }

        // Link or CollectionPage
        return Util::validateLink($value) || Util::validateCollectionPage($value);
    }
}
