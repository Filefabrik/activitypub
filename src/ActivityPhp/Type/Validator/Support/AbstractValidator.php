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
     * Define expected Classes or interfaces directly in validator
     *
     * @var class-string[]
     */
    abstract protected array $expectedClasses {
        get;
        set;
    }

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
