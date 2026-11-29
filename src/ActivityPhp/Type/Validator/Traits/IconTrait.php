<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Util;

trait IconTrait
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
    private function _validate(mixed $value, object $container): bool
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
