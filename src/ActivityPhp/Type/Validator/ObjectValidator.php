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

namespace ActivityPhp\Type\Validator;

use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\Core\Interfaces\ActivityExtendInterface;
use ActivityPhp\Type\Extended\Object\Relationship;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\ObjectValidator is a dedicated
 * validator for object attribute.
 */
final class ObjectValidator implements ValidatorInterface
{
    /**
     * Validate an object value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // Container is an ObjectType or a Link
        Util::subclassOfStrict(
            $container,
            [ActivityExtendInterface::class, AbstractObjectInterface::class, Relationship::class],

        );

        // URL
        if (is_string($value)) {
            return Util::validateUrl($value)
                || Util::validateOStatusTag($value);
        }
        // todo if it is in offer context and the type is object allow type and name without instanciation of type

        if (is_array($value)) {
            $value = Util::arrayToType($value);
        }

        // Link or Object
        if (is_object($value)) {
            return Util::validateLink($value)
                || Util::isObjectType($value);
        }

        // Collection
        if (is_array($value)) {
            foreach ($value as $item) {
                if (is_string($item) && Util::validateUrl($item)) {
                    continue;
                }

                if (is_array($item)) {
                    $item = Util::arrayToType($item);
                }

                if (is_object($item) && Util::subclassOfStrict($item, [AbstractObjectType::class])) {
                    continue;
                }

                return false;
            }

            return count($value) > 0;
        }

        return false;
    }
}
