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
use ActivityPhp\Type\Extended\Object\Place;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator\Support\AbstractValidator;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\LongitudeValidator is a dedicated
 * validator for longitude attribute.
 */
final class LongitudeValidator implements ValidatorInterface
{
    /**
     * @var array<int,class-string<AbstractObjectInterface>>
     */
    public static array $expectedClasses = [Place::class];

    /**
     * Validate a longitude value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // Validate that container is a Place
        AbstractValidator::isSubclass(self::class, $container);

        return Util::between($value, -180, 180);
    }
}
