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
use ActivityPhp\Type\Extended\Activity\Question;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator\Support\AbstractValidator;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\ClosedValidator is a dedicated
 * validator for closed attribute.
 */
final class ClosedValidator implements ValidatorInterface
{
    /**
     * @var array<int,class-string<AbstractObjectInterface>>
     */
    public static array $expectedClasses = [Question::class];

    /**
     * Validate an CLOSED attribute value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // Validate that container is a Question type
        AbstractValidator::isSubclass(self::class, $container);

        // Can be a boolean
        if (is_bool($value)) {
            return true;
        }

        if (is_string($value)) {
            if (
                // Can be a datetime
                Util::validateDatetime($value) ||
                // Can be an URL
                Util::validateUrl($value)
            ) {
                return true;
            }
        }

        if (is_array($value)) {
            $value = Util::arrayToType($value);
        }

        // An Object or a Link
        if ($value instanceof AbstractObjectInterface) {
            return Util::validateLink($value) || Util::validateObject($value);
        }

        return false;
    }
}
