<?php

namespace ActivityPhpTest\TestClasses;

use ActivityPhp\APObjectInterface;
use ActivityPhp\Type\ValidatorInterface;

final class MyCustomValidator implements ValidatorInterface
{
    /**
     * Validate a custom attribute value
     *
     */
    public function validate($value, APObjectInterface $container): bool
    {
        return 'Bad value' !== $value;
    }
}
