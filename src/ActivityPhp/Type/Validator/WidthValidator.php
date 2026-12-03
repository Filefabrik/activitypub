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
use ActivityPhp\Type\Core\Interfaces\LinkInterface;
use ActivityPhp\Type\Extended\Object\Document;
use ActivityPhp\Type\Extended\Object\Image;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator\Support\AbstractValidator;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\WidthValidator is a dedicated
 * validator for width attribute.
 */
final class WidthValidator implements ValidatorInterface
{
    /**
     * @var array<int,class-string<AbstractObjectInterface|LinkInterface>>
     */
    public static array $expectedClasses = [LinkInterface::class, Image::class, Document::class];

    /**
     * Validate height value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // Validate that container is a Link, an Image or a Document
        AbstractValidator::isSubclass(self::class, $container);

        // Must be a non-negative integer
        return Util::validateNonNegativeInteger($value);
    }
}
