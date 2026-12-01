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
use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\Validator\Support\AbstractValidator;
use ActivityPhp\Type\Validator\Traits\TimeTrait;
use ActivityPhp\Type\ValidatorInterface;
use Exception;

/**
 * \ActivityPhp\Type\Validator\EndTimeValidator is a dedicated
 * validator for endTime attribute.
 */
final class EndTimeValidator implements ValidatorInterface
{
    use TimeTrait;

    /**
     * @var array<int,class-string<AbstractObjectInterface>>
     */
    public static array $expectedClasses = [AbstractObjectType::class];

    /**
     * @throws Exception
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        AbstractValidator::isSubclass(self::class, $container);

        return $this->_validate($value);
    }
}
