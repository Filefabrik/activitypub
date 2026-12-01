<?php

declare(strict_types=1);

/*
 * This file is part of the ActivityPhp package.
 *
 * Copyright (c) landrok at github.com/landrok
 *
 * For the full copyright and license information, please see
 * <https://github.com/landrok/activitypub/blob/master/LICENSE>.
 */

namespace ActivityPhp\Type;

use ActivityPhp\Exceptions\ValueExceptionActivityPub;
use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;

/**
 * \ActivityPhp\Type\Validator is an abstract class for attribute validation.
 * Todo Make a Pool to have more then one Validator per Request to handle different ActivityPub implementations/Frameworks
 */
abstract class Validator
{
    /**
     * Contains all custom validators
     *
     * @var array<string,\ActivityPhp\Type\ValidatorInterface>
     *
     * [ 'attributeName' => CustomValidatorClassName::class ]
     */
    protected static array $validators = [];

    /**
     * Validate an attribute value for given attribute name and
     * container object.
     *
     * @throws ValueExceptionActivityPub if $container is not an object
     */
    public static function validate(string $name, mixed $value, AbstractObjectInterface $container): bool
    {
        // Perform validation
        if (array_key_exists($name, self::$validators) && TypeConfiguration::isStrict()) {
            return self::$validators[$name]->validate($value, $container);
        }

        // Try to load a default validator
        $validatorName = sprintf('\ActivityPhp\Type\Validator\%sValidator', ucfirst($name));

        if (class_exists($validatorName) && TypeConfiguration::isStrict()) {
            self::add($name, $validatorName);

            return self::validate($name, $value, $container);
        }

        // There is no validator for this attribute
        return true;
    }

    /**
     * Add a new validator in the pool.
     * It checks that it implements Validator\Interface
     *
     * @param string              $name  An attribute name to validate.
     * @param string|object|mixed $class A validator class name
     *
     * @throws ValueExceptionActivityPub if validator class does not implement
     *                                   \ActivityPhp\Type\Helper\ValidatorInterface
     */
    public static function add(string $name, mixed $class): void
    {
        $validator = new $class();

        if (!($validator instanceof ValidatorInterface)) {
            throw new ValueExceptionActivityPub(
                sprintf(
                    'Validator "%s" MUST implement "%s" interface',
                    get_class($validator),
                    ValidatorInterface::class,
                ),
            );
        }

        self::$validators[$name] = $validator;
    }
}
