<?php

namespace ActivityPhpTest\TestClasses;

use ActivityPhp\APObjectInterface;
use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\ValidatorInterface;

final class MyCustomValidator implements ValidatorInterface
{
    /**
     * Validate a custom attribute value
     *
     */
    public function validate($value, AbstractObjectInterface $container): bool
    {
        return 'Bad value' !== $value;
    }
}
