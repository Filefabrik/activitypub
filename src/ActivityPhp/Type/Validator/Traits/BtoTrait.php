<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;

trait BtoTrait
{
    use ListOrObjectTrait;
    use LinkOrUrlObjectTrait;

    /**
     * Validate a bto value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private function _validate(mixed $value, AbstractObjectInterface $container): bool
    {
        return $this->validateListOrObject(
            $value,
            $container,
            $this->getLinkOrUrlObjectValidator(),
        );
    }
}
