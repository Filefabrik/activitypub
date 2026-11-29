<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

trait BtoTrait
{
    use ListOrObjectTrait;
    use LinkOrUrlObjectTrait;

    /**
     * Validate a bto value
     *
     * @param string $value
     * @param mixed  $container An Object type
     *

     */
    private function _validate(mixed $value, object $container): bool
    {
        return $this->validateListOrObject(
            $value,
            $container,
            $this->getLinkOrUrlObjectValidator(),
        );
    }
}
