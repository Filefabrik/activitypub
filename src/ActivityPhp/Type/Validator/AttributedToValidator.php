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
use ActivityPhp\Type\Validator\Traits\CollectionActorsTrait;
use ActivityPhp\Type\Validator\Traits\ListOrObjectTrait;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\AttributedToValidator is a dedicated
 * validator for attributedTo attribute.
 */
final class AttributedToValidator implements ValidatorInterface
{
    use ListOrObjectTrait;
    use CollectionActorsTrait;

    /**
     * Validate an attributedTo value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        return $this->validateListOrObject(
            $value,
            $container,
            $this->getCollectionActorsValidator(),
        );
    }
}
