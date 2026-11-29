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
use ActivityPhp\Type\Validator\Traits\StringTrait;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\PreferredUsernameValidator is a dedicated
 * validator for preferredUsername attribute.
 */
class PreferredUsernameValidator implements ValidatorInterface
{
    use StringTrait;

    /**
     * Validate preferredUsername value
     *
     * @param string $value
     * @param mixed  $container An Actor
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function validate(mixed $value, APObjectInterface $container): bool
    {
        // Validate that container is an Actor
        Util::subclassOfStrict($container, AbstractActor::class);

        return $this->validateString($value);
    }
}
