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
use ActivityPhp\Type\Core\Interfaces\LinkInterface;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator\Support\AbstractValidator;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\UrlValidator is a dedicated
 * validator for url attribute.
 */
final class UrlValidator implements ValidatorInterface
{
    /**
     * @var array<int,class-string<AbstractObjectInterface>>
     */
    public static array $expectedClasses = [AbstractObjectType::class];

    /**
     * Validate url value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // Validate that container is an ObjectType
        AbstractValidator::isSubclass(self::class, $container);

        // Must be a valid URL
        if (is_array($value) && is_int(key($value))) {
            return array_all($value, fn (string|array $item): bool => $this->validateUrlOrLink($item));
        }

        return $this->validateUrlOrLink($value);
    }

    /**
     * Validate that a value is a Link or an URL
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private function validateUrlOrLink(string|array|LinkInterface $value): bool
    {
        return Util::validateUrl($value) || Util::validateLink($value) || Util::validateMagnet($value);
    }
}
