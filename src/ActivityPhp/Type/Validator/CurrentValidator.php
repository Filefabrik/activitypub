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
use ActivityPhp\Type\Validator\Traits\CurrentTrait;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\CurrentValidator is a dedicated
 * validator for current attribute.
 */
final class CurrentValidator implements ValidatorInterface
{
    use CurrentTrait;

    /**
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        return $this->_validate($value, $container);
    }
}
