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
use ActivityPhp\Type\Extended\Object\Profile;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator\Support\AbstractValidator;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\DescribesValidator is a dedicated validator for describes attribute.
 */
final class DescribesValidator implements ValidatorInterface
{
    /**
     * @var array<int,class-string<AbstractObjectInterface>>
     */
    public static array $expectedClasses = [Profile::class];

    /**
     * Validate an DESCRIBES attribute value
     *
     * @param mixed                                                     $value
     * @param \ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface $container A Profile type
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @return bool
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // Validate that container is a Tombstone type
        AbstractValidator::isSubclass(self::class, $container);

        if (is_array($value)) {
            $value = Util::arrayToType($value);
        }
        // Link type
        if (is_object($value)) {
            return Util::subclassOfStrict($value, AbstractObjectInterface::class);
        }

        return false;
    }

}
