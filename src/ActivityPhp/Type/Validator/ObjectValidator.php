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

use ActivityPhp\APObjectInterface;
use ActivityPhp\Type\Core\AbstractActivityAbstract;
use ActivityPhp\Type\Core\AbstractObjectType;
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
     * @param string|array|object $value
     * @param object              $container
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public function validate(mixed $value, APObjectInterface $container): bool
    {
        // Container is an ObjectType or a Link
        Util::subclassOfStrict(
            $container,
            [AbstractActivityAbstract::class, Relationship::class],

        );

        // URL
        if (is_string($value)) {
            return Util::validateUrl($value)
                || Util::validateOstatusTag($value);
        }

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
