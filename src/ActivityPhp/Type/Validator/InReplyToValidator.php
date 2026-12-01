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
use ActivityPhp\Type\Validator\Traits\InReplyToTrait;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\InReplyToValidator is a dedicated
 * validator for inReplyTo attribute.
 */
final class InReplyToValidator implements ValidatorInterface
{
    use InReplyToTrait;

    /**
     * @var array<int,class-string<AbstractObjectInterface>>
     */
    public static array $expectedClasses = [AbstractObjectType::class];

    /**
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        return $this->_validate($value, $container);
    }
}
