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
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator\Traits\ActorTrait;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\TargetValidator is a dedicated validator for target attribute.
 */
final class TargetValidator implements ValidatorInterface
{
    use ActorTrait;

    /** Validate an Actor object type
     *
     * @param AbstractObjectInterface|array<AbstractObjectInterface> $item
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @return bool
     */
    protected function validateObject(AbstractObjectInterface|array $item): bool
    {
        $item = Util::toAbstractObject($item);
        Util::subclassOfStrict(
            $item,
            [
                LinkInterface::class,
                AbstractObjectInterface::class,

            ],
        );

        return true;
    }
}
