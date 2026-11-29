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
use ActivityPhp\Type\Core\Link;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\HrefValidator is a dedicated
 * validator for href attribute.
 */
final class HrefValidator implements ValidatorInterface
{
    /**
     * Validate href value
     *
     * @param string $value
     * @param mixed  $container An object
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public function validate(mixed $value, APObjectInterface $container): bool
    {
        // Validate that container is a Link or an Object
        Util::subclassOfStrict(
            $container,
            [Link::class, AbstractObjectType::class],

        );

        // Must be a valid URL or a valid magnet link
        return Util::validateUrl($value) || Util::validateMagnet($value);
    }
}
