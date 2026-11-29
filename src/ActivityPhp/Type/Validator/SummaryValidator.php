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
use ActivityPhp\Type\Validator\Support\AbstractValidator;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\SummaryValidator is a dedicated
 * validator for summary attribute.
 */
final class SummaryValidator implements ValidatorInterface
{
    /**
     * @var array<int,class-string<APObjectInterface>>
     */
    public static array $expectedClasses = [AbstractObjectType::class];

    /**
     * Validate a summary attribute value
     *
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public function validate(mixed $value, APObjectInterface $container): bool
    {
        // Validate that container is an ObjectType type
        AbstractValidator::isSubclass(self::class, $container);

        // Must be a string
        return null === $value || is_string($value);
    }
}
