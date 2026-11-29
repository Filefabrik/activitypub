<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Util;

trait ListOrObjectTrait
{
    use ObjectCollectionTrait;

    /**
     * Validate an attribute value
     *
     * @param mixed                          $value
     * @param \ActivityPhp\APObjectInterface $container An object
     * @param callable                       $callback  A dedicated validator
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private function validateListOrObject($value, $container, callable $callback): bool
    {
        Util::subclassOfStrict($container, AbstractObjectType::class);

        // Not supported: Can be a JSON string
        // Must be a value like an URL, a text
        if (is_string($value)) {
            return $callback($value);
        }

        if (is_array($value)) {
            // Can be empty
            if (!count($value)) {
                return true;
            }

            // A collection
            if (is_int(key($value))) {
                return $this->validateObjectCollection($value, $callback);
            }

            $value = Util::arrayToType($value);
        }

        if (!is_object($value)) {
            return false;
        }

        return $callback($value);
    }
}
