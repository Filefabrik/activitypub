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

use ActivityPhp\Type\Validator\Traits\LinkOrUrlObjectTrait;
use ActivityPhp\Type\Validator\Traits\ListOrObjectTrait;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\CcValidator is a dedicated
 * validator for cc attribute.
 */
class CcValidator implements ValidatorInterface
{

    use ListOrObjectTrait;
    use LinkOrUrlObjectTrait;

    /**
     * Validate a cc value
     *
     * @param string $value
     * @param mixed  $container An Object type
     *
     * @throws \Exception
     */
    public function validate(mixed $value, object $container): bool
    {
        return $this->validateListOrObject(
            $value,
            $container,
            $this->getLinkOrUrlObjectValidator(),
        );
    }
}
