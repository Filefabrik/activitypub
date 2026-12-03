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
use ActivityPhp\Type\Core\Interfaces\AbstractObjectTypeInterface;
use ActivityPhp\Type\Core\Interfaces\LinkInterface;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator\Support\AbstractValidator;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\IdValidator is a dedicated
 * validator for id attribute.
 */
final class IdValidator extends AbstractValidator implements ValidatorInterface
{
    /**
     * Validate an ID attribute value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        Util::subclassOfStrict($container, [AbstractObjectTypeInterface::class, LinkInterface::class]);

        return Util::validateUrl($value) || Util::validateOStatusTag($value);
    }
}
