<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Util;
use ActivityPhp\Type\Validator;

trait MapTrait
{
    /**
     * Validate a map attribute value.
     *
     * @param string                         $type      An attribute name
     * @param mixed                          $map
     * @param \ActivityPhp\APObjectInterface $container A valid container
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    private function validateMap(string $type, $map, $container): bool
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
