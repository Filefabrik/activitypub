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
use ActivityPhp\Type\Validator\Traits\LinkOrUrlObjectTrait;
use ActivityPhp\Type\Validator\Traits\ListOrObjectTrait;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\BccValidator is a dedicated
 * validator for bcc attribute.
 */
final class BccValidator implements ValidatorInterface
{

    use ListOrObjectTrait;
    use LinkOrUrlObjectTrait;

    /**
     * Validate a bcc value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        return $this->validateListOrObject(
            $value,
            $container,
            $this->getLinkOrUrlObjectValidator(),
        );
    }
}
