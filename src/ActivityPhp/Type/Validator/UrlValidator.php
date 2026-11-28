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
use ActivityPhp\Type\Core\Link;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\ValidatorInterface;
use Exception;

/**
 * \ActivityPhp\Type\Validator\UrlValidator is a dedicated
 * validator for url attribute.
 */
final class UrlValidator implements ValidatorInterface
{
    /**
     * Validate url value
     *
     * @param string|array $value
     * @param mixed        $container A Link
     *
     * @throws Exception
     */
    public function validate($value, $container): bool
    {
        // Validate that container is an ObjectType
        Util::subclassOf($container, AbstractObjectType::class, true);

        // Must be a valid URL
        if (is_array($value) && is_int(key($value))) {
            return array_all($value, fn ($item) => $this->validateUrlOrLink($item));
        }

        return $this->validateUrlOrLink($value);
    }

    /**
     * Validate that a value is a Link or an URL
     *
     * @param string|Link|array $value
     *
     * @return bool
     */
    protected function validateUrlOrLink(string|Link|array $value): bool
    {
        return Util::validateUrl($value)
            || Util::validateLink($value)
            || Util::validateMagnet($value);
    }
}
