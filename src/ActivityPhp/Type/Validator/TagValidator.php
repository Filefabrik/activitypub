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
use ActivityPhp\Type\Validator\Traits\CollectionItemsTrait;
use ActivityPhp\Type\Validator\Traits\ObjectCollectionTrait;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\TagValidator is a dedicated
 * validator for tag attribute.
 */
final class TagValidator implements ValidatorInterface
{
    use ObjectCollectionTrait;
    use CollectionItemsTrait;

    /**
     * Validate a tag value
     *
     * @param array $value
     * @param mixed $container An Object type
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        if (!count($value)) {
            return true;
        }

        return $this->validateObjectCollection(
            $value,
            $this->getCollectionItemsValidator(),
        );
    }
}
