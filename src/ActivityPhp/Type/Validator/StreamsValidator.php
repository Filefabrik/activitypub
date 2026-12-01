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
use ActivityPhp\Type\Core\Interfaces\ActorInterface;
use ActivityPhp\Type\Validator\Support\AbstractValidator;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\StreamsValidator is a dedicated
 * validator for streams attribute.
 */
final class StreamsValidator implements ValidatorInterface
{
    /**
     * @var array<int,class-string<AbstractObjectInterface>>
     */
    public static array $expectedClasses = [ActorInterface::class];

    /**
     * Validate streams value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // Validate that container is an Actor
        AbstractValidator::isSubclass(self::class, $container);

        // Must be an array
        // @todo Better validation should be done
        return is_array($value);
    }
}
