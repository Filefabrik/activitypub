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

use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\Core\Interfaces\CollectionInterface;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\TotalItemsValidator is a dedicated
 * validator for totalItems attribute.
 */
final class TotalItemsValidator implements ValidatorInterface
{
    /**
     * Validate totalItems value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // Container type is Collection
        Util::subclassOfStrict($container, CollectionInterface::class);

        // Must be a non-negative integer
        return Util::validateNonNegativeInteger($value);
    }
}
