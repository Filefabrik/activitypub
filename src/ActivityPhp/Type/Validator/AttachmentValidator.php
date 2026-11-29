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

use ActivityPhp\Type\Validator\Traits\AttachmentTrait;
use ActivityPhp\Type\Validator\Traits\ListOrObjectTrait;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\AttachmentValidator is a dedicated
 * validator for attachment attribute.
 */
class AttachmentValidator implements ValidatorInterface
{

    use ListOrObjectTrait;
    use AttachmentTrait;

    /**
     * Validate an attachment value
     *
     * @param array $value
     * @param mixed $container An Object type
     *
     * @throws \Exception
     */
    public function validate(mixed $value, object $container): bool
    {
        if (is_array($value) && !count($value)) {
            return true;
        }

        return $this->validateListOrObject(
            $value,
            $container,
            $this->getAttachmentValidator(),
        );
    }
}
