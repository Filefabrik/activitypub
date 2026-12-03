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
use ActivityPhp\Type\Core\Interfaces\ActorInterface;
use ActivityPhp\Type\Util;

use ActivityPhp\Type\Validator\Traits\ListOrObjectTrait;
use ActivityPhp\Type\ValidatorInterface;

/**
 * \ActivityPhp\Type\Validator\AttributedToValidator is a dedicated
 * validator for attributedTo attribute.
 */
final class AttributedToValidator implements ValidatorInterface
{
    use ListOrObjectTrait;

    /**
     * Validate an attributedTo value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    public function validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // todo attributedTo: "The attributed entities might not be Actors. For instance, an object might be attributed to the completion of another activity."
        //{
        //  "@context": "https://www.w3.org/ns/activitystreams",
        //  "type": "Image",
        //  "name": "My cat taking a nap",
        //  "url": "http://example.org/cat.jpeg",
        //  "attributedTo": [
        //    {
        //      "type": "Person",
        //      "name": "Sally"
        //    }
        //  ]
        //}
        $closure = static function ($item): bool {
            if (is_string($item)) {
                return Util::validateUrl($item);
            }

            if (is_array($item)) {
                $item = Util::arrayToType($item);
            }

            if (!is_object($item)) {
                return false;
            }
            // @false id must be filled
            // todo id must not be filled because this class validates only ag
            if ($item instanceof ActorInterface) {
                return true;
            }

            if (Util::validateObject($item)) {
                return true;
            }

            return Util::validateLink($item);
        };

        return $this->validateListOrObject(
            $value,
            $container,
            $closure,
        );
    }
}
