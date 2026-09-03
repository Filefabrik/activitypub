<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator;

use ActivityPhp\Type\Core\Collection;
use ActivityPhp\Type\Core\Contracts\CollectionInterface;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\ValidatorInterface;
use Exception;

abstract class AbstractCurrentValidator implements ValidatorInterface
{
    /**
     * Validate a current attribute value
     *
     * @param string $value
     * @param mixed  $container
     *
     * @throws Exception
     */
    public function validate($value, $container): bool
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
