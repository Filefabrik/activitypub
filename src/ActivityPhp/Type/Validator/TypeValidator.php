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
use ActivityPhp\Type\Core\Link;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator\Traits\StringTrait;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\TypeValidator is a dedicated
 * validator for type attribute.
 */
final class TypeValidator implements ValidatorInterface
{

    use StringTrait;

    /**
     * Validate a type value
     *
     * @param string $value
     * @param mixed  $container An Object type
     *
     * @throws \Exception
     */
    public function validate(mixed $value, object $container): bool
    {
        // Validate that container is an ObjectType or a Link
        Util::subclassOf(
            $container,
            [AbstractObjectType::class, Link::class],
            true,
        );

        return $this->validateString(
            $value,
        );
    }
}
