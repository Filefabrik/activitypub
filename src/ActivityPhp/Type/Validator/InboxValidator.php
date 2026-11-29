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
use ActivityPhp\Type\Core\OrderedCollection;
use ActivityPhp\Type\Core\OrderedCollectionPage;
use ActivityPhp\Type\Extended\AbstractActor;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator\Support\AbstractValidator;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\InboxValidator is a dedicated
 * validator for inbox attribute.
 */
class InboxValidator implements ValidatorInterface
{
    /**
     * @var array<int,class-string<APObjectInterface>>
     */
    public static array $expectedClasses = [AbstractActor::class];

    /**
     * Validate a inbox attribute value
     *
     * @param string|object $value
     * @param mixed         $container
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @todo Support indirect reference for followers attribute?
     */
    public function validate(mixed $value, APObjectInterface $container): bool
    {
        // Validate that container is an AbstractActor type
        AbstractValidator::isSubclass(self::class, $container);

        if (is_string($value)) {
            return Util::validateUrl($value);
        }

        // An OrderedCollection
        return is_object($value) && $this->validateObject($value);
    }

    /**
     * Validate that it is an OrderedCollection
     *
     * @param object $collection
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    protected function validateObject($collection): bool
    {
        return Util::subclassOf($collection, OrderedCollection::class) ||
            Util::subclassOf($collection, OrderedCollectionPage::class);
    }
}
