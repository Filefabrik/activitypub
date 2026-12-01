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
use ActivityPhp\Type\Util;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\MediaTypeValidator is a dedicated
 * validator for mediaType attribute.
 */
final class MediaTypeValidator implements ValidatorInterface
{
    /**
     * Validate a mediaType attribute value
     *
     * @param string $value
     * @param mixed  $container
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        return null === $value || Util::validateMediaType($value);
    }
}
