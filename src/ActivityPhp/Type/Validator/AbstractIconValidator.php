<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator;

use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\ValidatorInterface;

abstract class AbstractIconValidator implements ValidatorInterface
{
    /**
     * Validate icon item
     *
     * @param mixed $value
     * @param mixed $container An object
     *
     * @throws \Exception
     * @throws \Exception
     * @todo Implement size checks
     * @todo Support Image objects and Link objects
     */
    public function validate($value, $container): bool
    {
        // Validate that container is a ObjectType
        Util::subclassOf($container, AbstractObjectType::class, true);

        if (is_string($value)) {
            return Util::validateUrl($value);
        }

        if (is_array($value)) {
            $value = Util::arrayToType($value);
        }

        if (is_array($value)) {
            foreach ($value as $_value) {
                if (is_array($_value)) {
                    $_value = Util::arrayToType($_value);
                }

                if (is_string($_value) && Util::validateUrl($_value)) {
                    continue;
                }

                if (!$this->validateObject($_value)) {
                    return false;
                }
            }

            return true;
        }

        // Must be an Image or a Link
        return $this->validateObject($value);
    }

    /**
     * Validate an object format
     *
     * @param object $item
     *
     * @throws \Exception
     * @throws \Exception
     */
    protected function validateObject($item): bool
    {
        return Util::validateLink($item)
            || Util::isType($item, 'Image');
    }
}
