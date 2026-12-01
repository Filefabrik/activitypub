<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator;

trait MapTrait
{
    /**
     * Validate a map attribute value.
     *
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private function validateMap(string $type, $map, AbstractObjectInterface $container): bool
    {
        // A map
        if (!is_array($map)) {
            return false;
        }

        return array_all(
            $map,
            fn ($value, $key): bool => Util::validateBcp47($key) && Validator::validate($type, $value, $container),
        );
    }
}
