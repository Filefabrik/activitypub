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
use ActivityPhp\Type\Extended\AbstractActor;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\StreamsValidator is a dedicated
 * validator for streams attribute.
 */
class StreamsValidator implements ValidatorInterface
{
    /**
     * Validate streams value
     *
     * @param array                          $value
     * @param \ActivityPhp\APObjectInterface $container An object
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public function validate(mixed $value, APObjectInterface  $container): bool
    {
        // Validate that container is an Actor
        Util::subclassOfStrict($container, AbstractActor::class);

        // Must be an array
        // @todo Better validation should be done
        return is_array($value);
    }
}
