<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Support;

use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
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
    public static function isSubclass(string $class, AbstractObjectInterface $container): void
    {
        Util::subclassOfStrict($container, $class::$expectedClasses);
    }
}
