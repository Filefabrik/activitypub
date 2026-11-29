<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Support;

use ActivityPhp\APObjectInterface;
use ActivityPhp\Type\Util;

/**
 * Better Testing and Validation for CoreTypes
 */
abstract class AbstractValidator
{

    /**
     * @param class-string $class
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public static function isSubclass(string $class, APObjectInterface $container): void
    {
        Util::subclassOfStrict($container, $class::$expectedClasses);
    }
}
