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
use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\GeneratorValidator is a dedicated
 * validator for generator attribute.
 */
final class GeneratorValidator implements ValidatorInterface
{
    /**
     * Validate a generator attribute value
     *
     * @param string|object|array $value
     * @param object              $container
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public function validate(mixed $value, APObjectInterface  $container): bool
    {
        // Validate that container has an ObjectType type
        Util::subclassOfStrict($container, AbstractObjectType::class);

        if (Util::validateUrl($value)) {
            return true;
        }

        if (is_array($value)) {
            $value = Util::arrayToType($value);
        }

        // MUST be a valid Actor type
        return Util::isActorType($value) || Util::validateLink($value);
    }
}
