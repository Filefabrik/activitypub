<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\APObjectInterface;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator\Support\AbstractValidator;

trait IconTrait
{
    /**
     * Validate icon item
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @todo Support Image objects and Link objects
     * @todo Implement size checks
     */
    private function _validate(mixed $value, APObjectInterface $container): bool
    {
        // Validate that container is a ObjectType
        AbstractValidator::isSubclass(self::class, $container);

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
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    protected function validateObject($item): bool
    {
        return Util::validateLink($item)
            || Util::isType($item, 'Image');
    }
}
